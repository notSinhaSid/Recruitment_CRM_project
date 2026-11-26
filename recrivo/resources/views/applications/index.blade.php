<x-app-layout header="Pipeline">

    <div
        x-data="{
            error: null,
            dragging: null,
            over: null,
            moving: false,

            onDrop(newStage, event) {
                const appId = event.dataTransfer.getData('text/plain');
                this.over = null;
                this.dragging = null;
                if (!appId) return;

                this.error = null;
                const card = document.getElementById('app-card-' + appId);
                const url = card?.dataset.transitionUrl;
                if (!url) return;

                this.moving = true;
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ stage: newStage }),
                })
                .then(async (response) => {
                    const data = await response.json();
                    if (!response.ok) {
                        throw new Error(data.error || 'Transition failed.');
                    }
                    window.location.reload();
                })
                .catch((err) => {
                    this.moving = false;
                    this.error = err.message;
                    setTimeout(() => this.error = null, 4000);
                });
            }
        }"
        class="h-full"
    >
        <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
            <p class="text-sm text-[var(--color-text-secondary)] pointer-coarse:hidden">
                Drag a card to move it forward, put it on hold, or reject it.
            </p>
            <p class="text-sm text-[var(--color-text-secondary)] hidden pointer-coarse:block">
                Swipe across stages. Tap a card to change its stage.
            </p>
            <a href="{{ route('applications.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[var(--color-primary)] text-white text-sm font-medium hover:bg-[var(--color-primary-light)] hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                New Application
            </a>
        </div>

        <div x-show="moving" x-cloak x-transition.opacity
             class="mb-4 flex items-center gap-2 text-sm text-[var(--color-text-secondary)]">
            <svg class="animate-spin h-4 w-4" viewBox="0 0 24 24" fill="none"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path></svg>
            Moving application...
        </div>

        <div x-show="error" x-cloak x-transition x-text="error"
             class="mb-4 rounded-lg border border-[var(--color-coral)]/30 bg-[var(--color-coral)]/5 px-4 py-3 text-sm text-[var(--color-coral)]"></div>

        <div class="stagger flex gap-4 overflow-x-auto snap-x snap-mandatory scroll-px-4 -mx-4 px-4 pb-3 scroll-thin
                    sm:grid sm:grid-cols-2 sm:overflow-visible sm:snap-none sm:mx-0 sm:px-0 sm:pb-0 md:grid-cols-3 xl:grid-cols-4">
            @php
                $stages = [
                    'applied' => 'Applied',
                    'screening' => 'Screening',
                    'interview' => 'Interview',
                    'offer' => 'Offer',
                    'hired' => 'Hired',
                    'on_hold' => 'On Hold',
                    'rejected' => 'Rejected',
                ];
            @endphp

            @foreach ($stages as $key => $label)
                <div
                    class="flex flex-col min-h-0 w-[80vw] max-w-xs shrink-0 snap-start sm:w-auto sm:max-w-none
                           bg-[var(--color-bg)] border border-[var(--color-border)] rounded-xl transition-all duration-200"
                    :class="over === '{{ $key }}' ? 'border-[var(--color-primary)] ring-4 ring-[var(--color-primary)]/10 bg-[var(--color-primary)]/5' : ''"
                    @dragover.prevent="over = '{{ $key }}'"
                    @dragleave.self="over = null"
                    @drop.prevent="onDrop('{{ $key }}', $event)"
                >
                    <div class="flex items-center justify-between px-4 py-4 border-b border-[var(--color-border)] shrink-0">
                        <h3 class="text-base font-semibold text-[var(--color-text)] truncate">{{ $label }}</h3>
                        <span class="text-sm font-medium text-[var(--color-text-secondary)] bg-white border border-[var(--color-border)] rounded-full px-2.5 py-0.5 shrink-0 ml-2">
                            {{ ($applicationsByStage[$key] ?? collect())->count() }}
                        </span>
                    </div>

                    <div class="p-3 space-y-3 overflow-y-auto scroll-thin max-h-[60vh] lg:max-h-[calc(100vh-22rem)]">
                        @forelse ($applicationsByStage[$key] ?? [] as $application)
                            <div
                                id="app-card-{{ $application->id }}"
                                draggable="true"
                                @dragstart="dragging = {{ $application->id }}; $event.dataTransfer.effectAllowed = 'move'; $event.dataTransfer.setData('text/plain', '{{ $application->id }}')"
                                @dragend="dragging = null; over = null"
                                :class="dragging === {{ $application->id }} ? 'opacity-40 scale-[0.98]' : ''"
                                data-transition-url="{{ route('applications.transition', $application) }}"
                                class="bg-[var(--color-card)] border border-[var(--color-border)] rounded-lg p-4 cursor-grab active:cursor-grabbing hover:shadow-md hover:-translate-y-0.5 hover:border-[var(--color-primary)]/30 transition-all duration-200"
                            >
                                <a href="{{ route('applications.show', $application) }}" class="block">
                                    <p class="text-sm font-semibold text-[var(--color-text)] truncate">
                                        {{ $application->candidate->first_name }} {{ $application->candidate->last_name }}
                                    </p>
                                    <p class="text-sm text-[var(--color-text-secondary)] mt-1 truncate">
                                        {{ $application->jobPosting->title }}
                                    </p>
                                    <p class="text-xs text-[var(--color-text-secondary)] mt-2">
                                        {{ $application->applied_at?->format('M j, Y') ?? '—' }}
                                    </p>
                                </a>
                            </div>
                        @empty
                            <p class="text-sm text-[var(--color-text-secondary)] text-center py-8">No applications</p>
                        @endforelse
                    </div>
                </div>
            @endforeach
        </div>
    </div>

</x-app-layout>