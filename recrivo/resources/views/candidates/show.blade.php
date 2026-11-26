<x-app-layout header="Candidate Details">

    <div class="max-w-3xl mx-auto">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between mb-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-semibold break-words text-[var(--color-text)]">{{ $candidate->first_name }} {{ $candidate->last_name }}</h2>
                <p class="text-sm text-[var(--color-text-secondary)] mt-1">{{ $candidate->email }}</p>
            </div>
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="{{ route('candidates.edit', $candidate) }}"
                    class="px-4 py-2 rounded-lg border border-[var(--color-border)] bg-[var(--color-card)] text-sm font-medium text-[var(--color-text)] hover:border-[var(--color-primary)] hover:shadow-sm transition-all duration-200">
                    Edit
                </a>
                <a href="{{ route('candidates.index') }}"
                    class="px-4 py-2 rounded-lg text-sm font-medium text-[var(--color-text-secondary)] hover:text-[var(--color-text)] transition">
                    Back to list
                </a>
            </div>
        </div>

        <div class="bg-[var(--color-card)] border border-[var(--color-border)] rounded-xl p-5 sm:p-8 shadow-sm">
            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5 sm:gap-y-6">
                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[var(--color-text-secondary)]">Phone</dt>
                    <dd class="mt-1 text-sm text-[var(--color-text)]">{{ $candidate->phone ?? '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[var(--color-text-secondary)]">LinkedIn</dt>
                    <dd class="mt-1 text-sm">
                        @if ($candidate->linkedin_url)
                            <a href="{{ $candidate->linkedin_url }}" target="_blank" rel="noopener" class="text-[var(--color-primary)] hover:underline break-all">{{ $candidate->linkedin_url }}</a>
                        @else
                            <span class="text-[var(--color-text)]">—</span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[var(--color-text-secondary)]">Years of Experience</dt>
                    <dd class="mt-1 text-sm text-[var(--color-text)]">{{ $candidate->years_of_experience ?? '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[var(--color-text-secondary)]">Source</dt>
                    <dd class="mt-1 text-sm text-[var(--color-text)]">{{ $candidate->source ?? '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-medium uppercase tracking-wide text-[var(--color-text-secondary)]">Resume</dt>
                    <dd class="mt-1 text-sm">
                        @if ($candidate->resume_path)
                            <a href="{{ Storage::url($candidate->resume_path) }}" target="_blank" class="text-[var(--color-primary)] hover:underline">View resume</a>
                        @else
                            <span class="text-[var(--color-text)]">Not uploaded</span>
                        @endif
                    </dd>
                </div>
            </dl>

            <div class="mt-6 pt-6 border-t border-[var(--color-border)]">
                <dt class="text-xs font-medium uppercase tracking-wide text-[var(--color-text-secondary)] mb-2">Notes</dt>
                <dd class="text-sm text-[var(--color-text)] leading-relaxed [&_p]:mb-2 [&_ul]:list-disc [&_ul]:pl-5 [&_ol]:list-decimal [&_ol]:pl-5 [&_a]:text-[var(--color-primary)] [&_a]:underline">
                    @if ($candidate->notes)
                        {!! $candidate->notes !!}
                    @else
                        —
                    @endif
                </dd>
            </div>
        </div>
    </div>

</x-app-layout>
