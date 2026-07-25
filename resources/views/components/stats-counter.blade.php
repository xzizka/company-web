@props([
    'value' => 0,
    'suffix' => '',
    'prefix' => '',
    'label' => '',
    'duration' => 2000,
    'class' => '',
])

<div x-data="{
    display: 0,
    target: {{ $value }},
    duration: {{ $duration }},
    init() {
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                this.animate();
                observer.disconnect();
            }
        }, { threshold: 0.3 });
        observer.observe(this.$el);
    },
    animate() {
        const start = performance.now();
        const step = (timestamp) => {
            const progress = Math.min((timestamp - start) / this.duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            this.display = Math.floor(eased * this.target);
            if (progress < 1) {
                requestAnimationFrame(step);
            } else {
                this.display = this.target;
            }
        };
        requestAnimationFrame(step);
    }
}" {{ $attributes }}>
    <div @class(['text-center', $class])>
        <div class="font-display text-4xl sm:text-5xl lg:text-6xl font-bold text-nexus-navy-950 dark:text-white mb-2">
            <span x-text="{{ json_encode($prefix) }}"></span><span x-text="display"></span><span x-text="{{ json_encode($suffix) }}"></span>
        </div>
        @if($label)
            <p class="text-nexus-navy-500 dark:text-nexus-navy-400 text-sm sm:text-base font-medium">{{ $label }}</p>
        @endif
    </div>
</div>
