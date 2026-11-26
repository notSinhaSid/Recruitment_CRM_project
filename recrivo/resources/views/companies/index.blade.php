<x-app-layout header="Client Companies">

    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <p class="text-sm text-[var(--color-text-secondary)]">
            {{ $companies->total() }} total client compan{{ $companies->total() === 1 ? 'y' : 'ies' }}
        </p>
        <a href="{{ route('companies.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[var(--color-primary)] text-white text-sm font-medium hover:bg-[var(--color-primary-light)] hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 5v14M5 12h14" />
            </svg>
            New Client Company
        </a>
    </div>

    <div class="bg-[var(--color-card)] border border-[var(--color-border)] rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto scroll-thin">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-[var(--color-border)] bg-[var(--color-bg)]">
                    <th class="text-left font-medium text-[var(--color-text-secondary)] px-4 sm:px-6 py-3">Name</th>
                    <th class="text-left font-medium text-[var(--color-text-secondary)] px-4 sm:px-6 py-3 hidden sm:table-cell">Industry</th>
                    <th class="text-left font-medium text-[var(--color-text-secondary)] px-4 sm:px-6 py-3 hidden md:table-cell">Location</th>
                    <th class="text-right font-medium text-[var(--color-text-secondary)] px-4 sm:px-6 py-3">Actions</th>
                </tr>
            </thead>
            <tbody class="stagger">
                @forelse ($companies as $company)
                    <tr class="border-b border-[var(--color-border)] last:border-0 hover:bg-[var(--color-bg)] transition-colors">
                        <td class="px-4 sm:px-6 py-4 font-medium text-[var(--color-text)]">
                            {{ $company->name }}
                            <p class="sm:hidden mt-0.5 text-xs font-normal text-[var(--color-text-secondary)]">{{ $company->industry ?? '—' }}</p>
                        </td>
                        <td class="px-4 sm:px-6 py-4 text-[var(--color-text-secondary)] hidden sm:table-cell">{{ $company->industry ?? '—' }}</td>
                        <td class="px-4 sm:px-6 py-4 text-[var(--color-text-secondary)] hidden md:table-cell">{{ $company->location ?? '—' }}</td>
                        <td class="px-4 sm:px-6 py-4">
                            <x-row-actions
                                :show-route="route('companies.show', $company)"
                                :edit-route="route('companies.edit', $company)"
                                :destroy-route="route('companies.destroy', $company)"
                                confirm-label="this client company"
                            />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-[var(--color-text-secondary)]">
                            No client companies yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $companies->links() }}
    </div>

</x-app-layout>
