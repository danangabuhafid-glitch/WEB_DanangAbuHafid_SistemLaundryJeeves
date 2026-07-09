<div class="table-responsive">
    <table class="table text-nowrap mb-0 align-middle">
        <thead class="text-dark fs-4">
            <tr>
                <th class="border-bottom-0">No</th>
                <th class="border-bottom-0">Nama</th>
                <th class="border-bottom-0">Email</th>
                <th class="border-bottom-0">Peran</th>
                <th class="border-bottom-0">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td class="border-bottom-0">{{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}</td>
                <td class="border-bottom-0">{{ $user->name }}</td>
                <td class="border-bottom-0">{{ $user->email }}</td>
                <td class="border-bottom-0">{{ $user->level->level_name ?? '-' }}</td>
                <td class="border-bottom-0">
                    <button type="button" class="btn btn-sm btn-outline-primary py-1 px-2 btn-edit-user"
                        data-id="{{ $user->id }}"
                        data-name="{{ $user->name }}"
                        data-email="{{ $user->email }}"
                        data-level="{{ $user->level_id }}">
                        <i class="ti ti-edit"></i>
                    </button>
                    @if(auth()->id() !== $user->id)
                    <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2 btn-delete-user"
                        data-id="{{ $user->id }}"
                        data-name="{{ $user->name }}"
                        data-url="{{ route('master.users.destroy', $user->id) }}">
                        <i class="ti ti-trash"></i>
                    </button>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada pengguna ditemukan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $users->links('pagination::bootstrap-5') }}
</div>
