<?php

namespace App\Http\Controllers;

use App\Http\Requests\Unit\AddMember;
use App\Http\Requests\Unit\Store;
use App\Http\Requests\Unit\Update;
use App\Http\Services\UnitService;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function __construct(protected UnitService $unitService) {}

    public function index(Request $request)
    {
        $units = $this->unitService->getUnits($request->only(['search', 'status_unit', 'per_page']));
        return view('units.index', compact('units'));
    }

    public function create()
    {
        return view('units.create');
    }

    public function store(Store $request)
    {
        $this->unitService->createUnit($request->validated());
        return redirect()->route('units.index')->with('success', 'Unit berhasil dibuat!');
    }

    public function show(Unit $unit)
    {
        $unit->load('members');
        $availableUsers = User::whereNull('unit_id')
            ->orWhere('unit_id', '!=', $unit->id)
            ->orderBy('nama_lengkap')
            ->get();

        return view('units.show', compact('unit', 'availableUsers'));
    }

    public function edit(Unit $unit)
    {
        return view('units.edit', compact('unit'));
    }

    public function update(Update $request, Unit $unit)
    {
        $this->unitService->updateUnit($unit, $request->validated());
        return redirect()->route('units.index')->with('success', 'Unit berhasil diperbarui!');
    }

    public function destroy(Unit $unit)
    {
        $result = $this->unitService->deleteUnit($unit);

        if ($result['success'] === false) {
            return redirect()->route('units.index')->with('error', $result['message']);
        }

        return redirect()->route('units.index')->with('success', 'Unit berhasil dihapus!');
    }

    public function addMember(AddMember $request, Unit $unit)
    {
        $user = $this->unitService->addMember($unit, $request->validated()['user_id']);

        return redirect()->route('units.show', $unit)
            ->with('success', "User {$user->nama_lengkap} berhasil ditambahkan ke unit!");
    }

    public function removeMember(Unit $unit, User $user)
    {
        $result = $this->unitService->removeMember($unit, $user);

        if ($result['success'] === false) {
            return redirect()->route('units.show', $unit)->with('error', $result['message']);
        }

        return redirect()->route('units.show', $unit)
            ->with('success', "User {$user->nama_lengkap} berhasil dikeluarkan dari unit!");
    }
}
