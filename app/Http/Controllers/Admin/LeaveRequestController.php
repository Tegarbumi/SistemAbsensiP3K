<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\AuditLog;
use App\Models\LeaveRequest;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    /**
     * Menampilkan daftar pengajuan izin / sakit / cuti PPPK.
     * Kepala Bidang hanya melihat pengajuan pada unit yang dikepalainya.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $isKabid = $user->role === 'kepala_bidang';
        $managedUnitIds = $isKabid ? $user->managedUnitIds() : [];

        $query = LeaveRequest::with(['employee.unit', 'approver', 'checker']);
        $summaryBase = LeaveRequest::query();

        if ($isKabid) {
            $filterUnit = fn ($q) => $q->whereIn('unit_id', $managedUnitIds);
            $query->whereHas('employee', $filterUnit);
            $summaryBase->whereHas('employee', $filterUnit);
        }

        if ($status = $request->input('status')) {
            if ($status !== 'all') {
                $query->where('status', $status);
            }
        }

        if ($jenis = $request->input('jenis')) {
            if ($jenis !== 'all') {
                $query->where('jenis', $jenis);
            }
        }

        if ($search = $request->input('search')) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        $summary = [
            'total' => (clone $summaryBase)->count(),
            'menunggu' => (clone $summaryBase)->where('status', 'menunggu')->count(),
            'disetujui' => (clone $summaryBase)->where('status', 'disetujui')->count(),
            'ditolak' => (clone $summaryBase)->where('status', 'ditolak')->count(),
        ];

        $leaveRequests = $query->orderByRaw("CASE WHEN status = 'menunggu' THEN 1 ELSE 2 END")
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.leave-requests.index', [
            'leaveRequests' => $leaveRequests,
            'summary' => $summary,
        ]);
    }

    /**
     * Menampilkan detail permohonan izin / sakit / cuti.
     */
    public function show(Request $request, LeaveRequest $leaveRequest): View
    {
        $leaveRequest->load(['employee.unit', 'approver', 'checker']);

        $user = $request->user();
        if ($user->role === 'kepala_bidang') {
            if (!in_array($leaveRequest->employee?->unit_id, $user->managedUnitIds(), true)) {
                abort(403, 'Anda hanya dapat mengakses pengajuan pegawai di unit kerja Anda.');
            }
        }

        return view('admin.leave-requests.show', [
            'leaveRequest' => $leaveRequest,
        ]);
    }

    /**
     * Kepala Bidang menyetujui pengajuan pegawai di unitnya.
     */
    public function approve(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $user = $request->user();
        $leaveRequest->loadMissing('employee');

        if (!in_array($leaveRequest->employee?->unit_id, $user->managedUnitIds(), true)) {
            abort(403, 'Anda hanya berwenang menyetujui pengajuan pegawai di unit kerja Anda.');
        }

        $leaveRequest->update([
            'status' => 'disetujui',
            'approved_by' => $user->id,
            'approved_at' => Carbon::now(),
            'rejection_reason' => null,
        ]);

        AuditLog::record(
            $user->id,
            'approve_leave',
            LeaveRequest::class,
            $leaveRequest->id,
            [
                'employee_id' => $leaveRequest->employee_id,
                'jenis' => $leaveRequest->jenis,
                'periode' => $leaveRequest->tanggal_mulai->format('Y-m-d') . ' s/d ' . $leaveRequest->tanggal_selesai->format('Y-m-d'),
            ]
        );

        return redirect()->back()
            ->with('success', 'Permohonan ' . ucfirst($leaveRequest->jenis) . ' telah disetujui. Administrator dapat mencatatnya ke rekap kehadiran.');
    }

    /**
     * Kepala Bidang menolak pengajuan pegawai di unitnya.
     */
    public function reject(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $user = $request->user();
        $leaveRequest->loadMissing('employee');

        if (!in_array($leaveRequest->employee?->unit_id, $user->managedUnitIds(), true)) {
            abort(403, 'Anda hanya berwenang menolak pengajuan pegawai di unit kerja Anda.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:500'],
        ]);

        $leaveRequest->update([
            'status' => 'ditolak',
            'approved_by' => $user->id,
            'approved_at' => Carbon::now(),
            'rejection_reason' => $validated['rejection_reason'] ?? null,
        ]);

        AuditLog::record(
            $user->id,
            'reject_leave',
            LeaveRequest::class,
            $leaveRequest->id,
            [
                'employee_id' => $leaveRequest->employee_id,
                'jenis' => $leaveRequest->jenis,
                'rejection_reason' => $leaveRequest->rejection_reason,
            ]
        );

        return redirect()->back()
            ->with('success', 'Permohonan ' . ucfirst($leaveRequest->jenis) . ' telah ditolak.');
    }

    /**
     * Administrator memeriksa kelengkapan pengajuan dan mencatatnya ke rekap kehadiran.
     */
    public function check(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        $user = $request->user();

        DB::transaction(function () use ($leaveRequest, $user) {
            $leaveRequest->update([
                'checked_by' => $user->id,
                'checked_at' => Carbon::now(),
            ]);

            if ($leaveRequest->status === 'disetujui') {
                $period = CarbonPeriod::create($leaveRequest->tanggal_mulai, $leaveRequest->tanggal_selesai);
                $keteranganText = ucfirst($leaveRequest->jenis) . ' (' . $leaveRequest->alasan . ')';

                foreach ($period as $date) {
                    $tanggalStr = $date->toDateString();

                    $attendance = Attendance::where('employee_id', $leaveRequest->employee_id)
                        ->whereDate('tanggal', $tanggalStr)
                        ->first();

                    if ($attendance) {
                        $attendance->update([
                            'status' => $leaveRequest->jenis,
                            'keterangan' => $keteranganText,
                        ]);
                    } else {
                        Attendance::create([
                            'employee_id' => $leaveRequest->employee_id,
                            'tanggal' => $tanggalStr,
                            'status' => $leaveRequest->jenis,
                            'keterangan' => $keteranganText,
                        ]);
                    }
                }
            }

            AuditLog::record(
                $user->id,
                $leaveRequest->status === 'disetujui' ? 'check_and_sync_leave' : 'check_leave',
                LeaveRequest::class,
                $leaveRequest->id,
                [
                    'employee_id' => $leaveRequest->employee_id,
                    'status' => $leaveRequest->status,
                ]
            );
        });

        $msg = $leaveRequest->status === 'disetujui'
            ? 'Kelengkapan diperiksa dan permohonan telah dicatat ke rekap kehadiran.'
            : 'Kelengkapan berkas permohonan telah diperiksa. Menunggu persetujuan Kepala Bidang.';

        return redirect()->back()->with('success', $msg);
    }
}
