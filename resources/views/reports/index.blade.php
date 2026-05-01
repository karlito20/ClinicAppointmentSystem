<x-app-layout>
    @php
        $maxPopularCount = max($popularServiceCounts->toArray() ?: [0]);
    @endphp

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-6 sm:px-6 lg:px-8">
        <div class="space-y-2">
            <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Reports</h1>
            <p class="text-sm text-slate-600">Monitor service performance and projected clinic revenue trends.</p>
        </div>

        <section class="grid gap-4 sm:grid-cols-2">
            <div class="border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Total Services</p>
                <div class="mt-3 text-3xl font-bold text-slate-900">{{ $totalServices }}</div>
                <p class="mt-2 text-sm text-slate-600">Active services configured in the clinic.</p>
            </div>

            <div class="border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500">Potential Revenue</p>
                <div class="mt-3 text-3xl font-bold text-slate-900">PHP {{ number_format($potentialRevenue, 2) }}</div>
                <p class="mt-2 text-sm text-slate-600">Projected for {{ $monthStart->format('F Y') }} (scheduled
                    only).</p>
            </div>
        </section>

        <section class="grid gap-8 xl:grid-cols-2">
            <div class="border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-slate-900 px-5 py-4 text-white">
                    <h2 class="text-lg font-semibold">Monthly Revenue Trend</h2>
                    <p class="text-xs text-slate-200">Last 12 months</p>
                </div>

                <div class="p-5">
                    <svg id="monthly-revenue-chart" viewBox="0 0 720 300" class="h-72 w-full" role="img"
                        aria-label="Monthly revenue line graph"></svg>
                    <div id="monthly-revenue-empty" class="hidden py-12 text-center text-sm text-slate-500">
                        No revenue data available for the selected period.
                    </div>
                </div>
            </div>

            <div class="border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 bg-slate-900 px-5 py-4 text-white">
                    <h2 class="text-lg font-semibold">Most Popular Services</h2>
                    <p class="text-xs text-slate-200">By appointment count this month</p>
                </div>

                <div class="space-y-4 p-5">
                    @forelse ($popularServiceLabels as $index => $label)
                        @php
                            $count = $popularServiceCounts[$index];
                            $barWidth = $maxPopularCount > 0 ? max(8, ($count / $maxPopularCount) * 100) : 0;
                        @endphp
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <span class="truncate font-medium text-slate-900">{{ $label }}</span>
                                <span class="text-slate-600">{{ $count }}</span>
                            </div>
                            <div class="h-2.5 w-full bg-slate-100">
                                <div class="h-2.5 bg-blue-600" style="width: {{ $barWidth }}%"></div>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center text-sm text-slate-500">
                            No service activity for this month.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>

    <script>
        (() => {
            const labels = @json($monthlyRevenueLabels);
            const values = @json($monthlyRevenueValues);
            const svg = document.getElementById('monthly-revenue-chart');
            const emptyState = document.getElementById('monthly-revenue-empty');

            if (!svg || !Array.isArray(values) || values.length === 0 || values.every((value) => Number(value) === 0)) {
                if (svg) {
                    svg.classList.add('hidden');
                }
                if (emptyState) {
                    emptyState.classList.remove('hidden');
                }
                return;
            }

            const width = 720;
            const height = 300;
            const left = 56;
            const right = 16;
            const top = 14;
            const bottom = 50;
            const plotWidth = width - left - right;
            const plotHeight = height - top - bottom;

            const maxValue = Math.max(...values, 1);
            const minValue = 0;

            const x = (index) => left + (plotWidth * (labels.length === 1 ? 0 : index / (labels.length - 1)));
            const y = (value) => top + ((maxValue - value) / (maxValue - minValue || 1)) * plotHeight;

            const ns = 'http://www.w3.org/2000/svg';

            const axis = document.createElementNS(ns, 'path');
            axis.setAttribute('d', `M ${left} ${top + plotHeight} H ${left + plotWidth}`);
            axis.setAttribute('stroke', '#94a3b8');
            axis.setAttribute('stroke-width', '1.5');
            axis.setAttribute('fill', 'none');
            svg.appendChild(axis);

            for (let i = 0; i <= 4; i++) {
                const guideValue = maxValue * (i / 4);
                const guideY = y(guideValue);

                const guide = document.createElementNS(ns, 'line');
                guide.setAttribute('x1', left);
                guide.setAttribute('x2', left + plotWidth);
                guide.setAttribute('y1', guideY);
                guide.setAttribute('y2', guideY);
                guide.setAttribute('stroke', '#e2e8f0');
                guide.setAttribute('stroke-width', '1');
                svg.appendChild(guide);

                const valueText = document.createElementNS(ns, 'text');
                valueText.setAttribute('x', 8);
                valueText.setAttribute('y', guideY + 4);
                valueText.setAttribute('fill', '#64748b');
                valueText.setAttribute('font-size', '11');
                valueText.textContent = `PHP ${Math.round(guideValue).toLocaleString()}`;
                svg.appendChild(valueText);
            }

            const points = values.map((value, index) => `${x(index)},${y(value)}`).join(' ');

            const line = document.createElementNS(ns, 'polyline');
            line.setAttribute('points', points);
            line.setAttribute('fill', 'none');
            line.setAttribute('stroke', '#2563eb');
            line.setAttribute('stroke-width', '3');
            line.setAttribute('stroke-linecap', 'round');
            line.setAttribute('stroke-linejoin', 'round');
            svg.appendChild(line);

            values.forEach((value, index) => {
                const circle = document.createElementNS(ns, 'circle');
                circle.setAttribute('cx', x(index));
                circle.setAttribute('cy', y(value));
                circle.setAttribute('r', '4');
                circle.setAttribute('fill', '#2563eb');
                svg.appendChild(circle);

                if (index % 2 === 0 || index === values.length - 1) {
                    const label = document.createElementNS(ns, 'text');
                    label.setAttribute('x', x(index));
                    label.setAttribute('y', height - 12);
                    label.setAttribute('text-anchor', 'middle');
                    label.setAttribute('fill', '#64748b');
                    label.setAttribute('font-size', '10');
                    label.textContent = labels[index];
                    svg.appendChild(label);
                }
            });
        })();
    </script>
</x-app-layout>
