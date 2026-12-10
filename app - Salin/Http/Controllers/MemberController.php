<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::withCount('loans');

        // cari berdasarkan nama atau NIM
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('nim', 'like', "%$search%");
            });
        }

        $members = $query->latest()->paginate(10)->withQueryString();

        return view('members.index', compact('members'));
    }

    public function create()
    {
        return view('members.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'nim' => 'required|max:20|unique:members,nim',
            'phone' => 'nullable|max:20',
        ]);

        Member::create($data);

        return redirect()->route('members.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    // halaman detail = riwayat peminjaman anggota
    public function show(Member $member)
    {
        $loans = $member->loans()->with('book')->latest()->get();
        return view('members.show', compact('member', 'loans'));
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'nim' => 'required|max:20|unique:members,nim,' . $member->id,
            'phone' => 'nullable|max:20',
        ]);

        $member->update($data);

        return redirect()->route('members.index')->with('success', 'Anggota berhasil diubah.');
    }

    public function destroy(Member $member)
    {
        if ($member->loans()->count() > 0) {
            return back()->with('error', 'Anggota tidak bisa dihapus karena sudah punya riwayat peminjaman.');
        }

        $member->delete();

        return redirect()->route('members.index')->with('success', 'Anggota berhasil dihapus.');
    }
}
