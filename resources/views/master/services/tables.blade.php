<div class="row g-4">
    <div class="col-12 col-lg-7 border-end">
        <h5 class="fw-semibold text-primary mb-3"><i class="ti ti-wash me-1"></i> Layanan Utama</h5>
        <div class="table-responsive">
            <table class="table text-nowrap mb-0 align-middle table-sm">
                <thead class="text-dark fs-4">
                    <tr>
                        <th class="border-bottom-0">No</th>
                        <th class="border-bottom-0">Nama</th>
                        <th class="border-bottom-0">Harga/Kg</th>
                        <th class="border-bottom-0">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mainServices as $service)
                    @php $cleanDesc = str_replace('[ADDON] ', '', $service->description); @endphp
                    <tr>
                        <td class="border-bottom-0">{{ $loop->iteration }}</td>
                        <td class="border-bottom-0">
                            <strong>{{ $service->service_name }}</strong>
                            @if($cleanDesc)
                                <br><small class="text-muted text-wrap" style="max-width: 150px; display:inline-block;">{{ $cleanDesc }}</small>
                            @endif
                        </td>
                        <td class="border-bottom-0">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                        <td class="border-bottom-0">
                            <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2 btn-edit-service" 
                                data-id="{{ $service->id }}" 
                                data-name="{{ $service->service_name }}" 
                                data-price="{{ $service->price }}" 
                                data-desc="{{ $cleanDesc }}" 
                                data-addon="0">
                                <i class="ti ti-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2 btn-delete-service" 
                                data-id="{{ $service->id }}" 
                                data-name="{{ $service->service_name }}"
                                data-url="{{ route('master.services.destroy', $service->id) }}">
                                <i class="ti ti-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada layanan utama.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="col-12 col-lg-5">
        <h5 class="fw-semibold text-secondary mb-3"><i class="ti ti-puzzle me-1"></i> Layanan Tambahan</h5>
        <div class="table-responsive">
            <table class="table text-nowrap mb-0 align-middle table-sm">
                <thead class="text-dark fs-4">
                    <tr>
                        <th class="border-bottom-0">No</th>
                        <th class="border-bottom-0">Nama</th>
                        <th class="border-bottom-0">Harga</th>
                        <th class="border-bottom-0">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($addonServices as $service)
                    @php $cleanDesc = str_replace('[ADDON] ', '', $service->description); @endphp
                    <tr>
                        <td class="border-bottom-0">{{ $loop->iteration }}</td>
                        <td class="border-bottom-0">
                            <strong>{{ $service->service_name }}</strong>
                            @if($cleanDesc)
                                <br><small class="text-muted text-wrap" style="max-width: 120px; display:inline-block;">{{ $cleanDesc }}</small>
                            @endif
                        </td>
                        <td class="border-bottom-0">+ Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                        <td class="border-bottom-0">
                            <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2 btn-edit-service" 
                                data-id="{{ $service->id }}" 
                                data-name="{{ $service->service_name }}" 
                                data-price="{{ $service->price }}" 
                                data-desc="{{ $cleanDesc }}" 
                                data-addon="1">
                                <i class="ti ti-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2 btn-delete-service" 
                                data-id="{{ $service->id }}" 
                                data-name="{{ $service->service_name }}"
                                data-url="{{ route('master.services.destroy', $service->id) }}">
                                <i class="ti ti-trash"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada add-on.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
