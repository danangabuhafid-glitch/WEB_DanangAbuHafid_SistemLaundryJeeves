<div class="table-responsive">
    <table class="table text-nowrap mb-0 align-middle">
        <thead class="text-dark fs-4">
            <tr>
                <th class="border-bottom-0">No</th>
                <th class="border-bottom-0">Nama</th>
                <th class="border-bottom-0">No. HP</th>
                <th class="border-bottom-0">Alamat</th>
                <th class="border-bottom-0">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
            <tr>
                <td class="border-bottom-0">{{ ($customers->currentPage() - 1) * $customers->perPage() + $loop->iteration }}</td>
                <td class="border-bottom-0">{{ $customer->customer_name }}</td>
                <td class="border-bottom-0">{{ $customer->phone }}</td>
                <td class="border-bottom-0">{{ $customer->address }}</td>
                <td class="border-bottom-0">
                    <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2 btn-edit-customer"
                        data-id="{{ $customer->id }}"
                        data-name="{{ $customer->customer_name }}"
                        data-phone="{{ $customer->phone }}"
                        data-address="{{ $customer->address }}">
                        <i class="ti ti-edit"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2 btn-delete-customer"
                        data-id="{{ $customer->id }}"
                        data-name="{{ $customer->customer_name }}"
                        data-url="{{ route('master.customers.destroy', $customer->id) }}">
                        <i class="ti ti-trash"></i>
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada pelanggan ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $customers->links('pagination::bootstrap-5') }}
</div>
