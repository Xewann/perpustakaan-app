<?php

namespace App\Http\Controllers;

use App\Http\Requests\MemberRequest;
use App\Models\Member;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $members = Member::query()
            ->when($request->search, function ($q, $s) {
                $q->where(function ($w) use ($s) {
                    $w->where('nama', 'ilike', "%{$s}%")
                      ->orWhere('no_anggota', 'ilike', "%{$s}%");
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('members/Index', [
            'members' => $members,
            'filters' => $request->only('search'),
        ]);
    }

    public function create()
    {
        return Inertia::render('members/Form', ['member' => null]);
    }

    public function store(MemberRequest $request)
    {
        Member::create($request->validated());

        return redirect()->route('members.index')->with('success', 'Anggota ditambahkan.');
    }

    public function edit(Member $member)
    {
        return Inertia::render('members/Form', ['member' => $member]);
    }

    public function update(MemberRequest $request, Member $member)
    {
        $member->update($request->validated());

        return redirect()->route('members.index')->with('success', 'Anggota diperbarui.');
    }

    public function destroy(Member $member)
    {
        if ($member->loans()->exists()) {
            return back()->with('error', 'Anggota punya riwayat peminjaman dan tidak bisa dihapus.');
        }

        $member->delete();

        return back()->with('success', 'Anggota dihapus.');
    }
}