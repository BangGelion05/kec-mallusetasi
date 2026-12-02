<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintManageController extends Controller
{
    public function index(Request $request): View
    {
        $counts = [
            'all' => Complaint::count(),
            'unread' => Complaint::where('status', 'unread')->count(),
            'read' => Complaint::where('status', 'read')->count(),
            'followed_up' => Complaint::where('status', 'followed_up')->count(),
        ];

        $query = Complaint::with('village');

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', 'like', '%' . $request->category . '%');
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('sender_name', 'like', "%{$search}%")
                  ->orWhere('ticket_number', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('review_content', 'like', "%{$search}%");
            });
        }

        $complaints = $query->latest('created_at')->paginate(12)->withQueryString();

        return view('admin.complaints.index', compact('complaints', 'counts'));
    }

    private function findComplaint(string $id): Complaint
    {
        return Complaint::with('village')
            ->where('id_complaint', $id)
            ->orWhere('ticket_number', $id)
            ->firstOrFail();
    }

    public function show(string $id): View
    {
        $complaint = $this->findComplaint($id);

        return view('admin.complaints.show', compact('complaint'));
    }

    public function updateStatus(Request $request, string $id): RedirectResponse
    {
        $complaint = $this->findComplaint($id);

        $validated = $request->validate([
            'status' => ['required', 'in:unread,read,followed_up'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $complaint->status = $validated['status'];
        if ($request->has('notes')) {
            $complaint->admin_notes = $validated['notes'];
        }
        $complaint->save();

        // Kirim notifikasi WhatsApp pembaruan status pengaduan
        try {
            app(\App\Services\FonnteWhatsappService::class)->sendComplaintStatusUpdated($complaint, $validated['notes'] ?? null);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('[Fonnte WA] Gagal kirim notifikasi update pengaduan: ' . $e->getMessage());
        }

        $label = match($complaint->status) {
            'unread' => 'Menunggu Verifikasi',
            'read' => 'Dalam Penanganan',
            'followed_up' => 'Selesai Ditindaklanjuti',
            default => 'Diperbarui'
        };

        return back()->with('success', "Status pengaduan {$complaint->ticket_number} berhasil diubah menjadi {$label}.");
    }
}

