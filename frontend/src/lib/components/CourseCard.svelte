<!-- src/lib/components/CourseCard.svelte -->
<script lang="ts">
    import type { Course } from '$lib/api';

    export let course: Course;
    export let onBuy: (id: number) => void;
    export let loading = false;

    function handleClick() {
        onBuy(course.id);
    }
</script>

<div class="course">
    <div class="course__info">
        <h3 class="course__title">{course.title}</h3>

        {#if course.has_access}
            <p class="course__status course__status--active">
                Доступ активен до: {course.expires_at}
            </p>
        {:else if course.expires_at}
            <p class="course__status course__status--expired">
                Доступ истёк: {course.expires_at}
            </p>
        {:else}
            <p class="course__status course__status--none">
                Нет доступа к курсу
            </p>
        {/if}
    </div>

    {#if !course.has_access}
        <button
            class="course__button"
            on:click={handleClick}
            disabled={loading}
        >
            {loading ? 'Покупка…' : 'Купить на 30 дней'}
        </button>
    {/if}
</div>

<style>
    .course {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    }

    .course__title {
        margin: 0 0 0.25rem;
        font-size: 1rem;
        font-weight: 600;
    }

    .course__status {
        margin: 0;
        font-size: 0.9rem;
    }

    .course__status--active {
        color: #0a7f24;
    }

    .course__status--expired {
        color: #b23b3b;
    }

    .course__status--none {
        color: #555;
    }

    .course__button {
        padding: 0.4rem 0.8rem;
        border-radius: 999px;
        border: none;
        cursor: pointer;
        background-color: #2563eb;
        color: white;
        font-size: 0.9rem;
        white-space: nowrap;
        transition: opacity 0.15s ease-out, transform 0.1s ease-out;
    }

    .course__button:disabled {
        opacity: 0.7;
        cursor: default;
    }

    .course__button:not(:disabled):hover {
        opacity: 0.9;
        transform: translateY(-1px);
    }
</style>
