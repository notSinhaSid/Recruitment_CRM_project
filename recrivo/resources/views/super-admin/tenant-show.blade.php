<x-super-admin-layout title="{{ $tenant->name }} — Super Admin">

    <a href="{{ route('super-admin.tenants') }}"
       class="group inline-flex items-center gap-1 text-sm mb-6 transition text-[var(--color-text-secondary)] hover:text-[var(--color-text)]">
        <span class="transition-transform duration-200 group-hover:-translate-x-0.5">←</span> All tenants
    </a>

    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between mb-6 sm:mb-8">
        <div class="min-w-0">
            <h1 class="text-xl font-semibold mb-1 break-words" style="color: var(--color-text);">{{ $tenant->name }}</h1>
            <p class="text-sm" style="color: var(--color-text-secondary);">Created {{ $tenant->created_at->format('M d, Y') }} · {{ $tenant->candidates_count }} candidates</p>
        </div>
        @if ($tenant->is_active)
            <span class="self-start shrink-0 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                  style="background: rgba(76,154,106,0.1); color: var(--color-success);">Active</span>
        @else
            <span class="self-start shrink-0 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium"
                  style="background: rgba(212,99,74,0.1); color: var(--color-coral);">Suspended</span>
        @endif
    </div>

    <h2 class="text-sm font-medium mb-3" style="color: var(--color-text-secondary);">Users ({{ $tenant->users->count() }})</h2>
    <div class="rounded-xl overflow-hidden mb-8 shadow-sm" style="background: var(--color-card); border: 1px solid var(--color-border);">
        <div class="overflow-x-auto scroll-thin">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase tracking-wide"
                        style="border-bottom: 1px solid var(--color-border); color: var(--color-text-secondary);">
                        <th class="px-4 sm:px-5 py-3 font-medium">Name</th>
                        <th class="px-4 sm:px-5 py-3 font-medium hidden sm:table-cell">Email</th>
                        <th class="px-4 sm:px-5 py-3 font-medium">Role</th>
                    </tr>
                </thead>
                <tbody class="stagger">
                    @foreach ($tenant->users as $user)
                        <tr class="last:border-0 transition-colors hover:bg-[var(--color-bg)]" style="border-bottom: 1px solid var(--color-border);">
                            <td class="px-4 sm:px-5 py-3" style="color: var(--color-text);">
                                {{ $user->first_name }} {{ $user->last_name }}
                                <p class="sm:hidden mt-0.5 text-xs break-all" style="color: var(--color-text-secondary);">{{ $user->email }}</p>
                            </td>
                            <td class="px-4 sm:px-5 py-3 hidden sm:table-cell" style="color: var(--color-text-secondary);">{{ $user->email }}</td>
                            <td class="px-4 sm:px-5 py-3" style="color: var(--color-text-secondary);">{{ $user->role->display_name ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
        <form method="POST" action="{{ route('super-admin.tenants.toggle', $tenant) }}">
            @csrf
            <button type="submit"
                    class="w-full sm:w-auto text-sm px-4 py-2 rounded-lg border transition-all duration-200 bg-[var(--color-card)] border-[var(--color-border)] text-[var(--color-text)] hover:border-[var(--color-primary)] hover:shadow-sm">
                {{ $tenant->is_active ? 'Suspend Tenant' : 'Activate Tenant' }}
            </button>
        </form>
        <form method="POST" action="{{ route('super-admin.tenants.destroy', $tenant) }}"
              onsubmit="return confirm('Permanently delete {{ $tenant->name }}? This deletes all its users, candidates, and applications. This cannot be undone.');">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="w-full sm:w-auto text-sm px-4 py-2 rounded-lg transition-all duration-200 bg-[var(--color-coral)]/10 text-[var(--color-coral)] hover:bg-[var(--color-coral)]/20">
                Delete Tenant Permanently
            </button>
        </form>
    </div>

</x-super-admin-layout>
