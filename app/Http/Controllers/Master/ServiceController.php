<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\TypeOfService;
use App\Http\Requests\StoreServiceRequest;
use App\Http\Requests\UpdateServiceRequest;

class ServiceController extends Controller
{
    public function index(\Illuminate\Http\Request $request)
    {
        $services = TypeOfService::orderBy('service_name')->get();
        $mainServices = $services->filter(function($s) {
            return !str_contains($s->description, '[ADDON]');
        });
        $addonServices = $services->filter(function($s) {
            return str_contains($s->description, '[ADDON]');
        });

        if ($request->ajax()) {
            return view('master.services.tables', compact('mainServices', 'addonServices'))->render();
        }

        return view('master.services.index', compact('mainServices', 'addonServices'));
    }

    public function create()
    {
        return view('master.services.create');
    }

    public function store(StoreServiceRequest $request)
    {
        $data = $request->validated();
        if ($request->has('is_addon') && $request->is_addon == 1) {
            $data['description'] = '[ADDON] ' . ($data['description'] ?? '');
        }
        $service = TypeOfService::create($data);
        
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Layanan berhasil ditambahkan!']);
        }
        
        return redirect()->route('master.services.index')->with('success', 'Service created successfully.');
    }

    public function edit($id)
    {
        $service = TypeOfService::findOrFail($id);
        return view('master.services.edit', compact('service'));
    }

    public function update(UpdateServiceRequest $request, $id)
    {
        $service = TypeOfService::findOrFail($id);
        $data = $request->validated();
        
        $desc = $data['description'] ?? '';
        $desc = str_replace('[ADDON] ', '', $desc); // Clean it first if it already has it

        if ($request->has('is_addon') && $request->is_addon == 1) {
            $data['description'] = '[ADDON] ' . $desc;
        } else {
            $data['description'] = $desc;
        }

        $service->update($data);
        
        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Layanan berhasil diperbarui!']);
        }
        
        return redirect()->route('master.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroy($id)
    {
        $service = TypeOfService::findOrFail($id);
        $service->delete();
        
        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Layanan berhasil dihapus!']);
        }
        
        return redirect()->route('master.services.index')->with('success', 'Service deleted successfully.');
    }
}
