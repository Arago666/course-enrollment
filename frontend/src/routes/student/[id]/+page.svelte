<script lang="ts">
    import { page } from '$app/stores';
    import { onMount } from 'svelte';
    import CourseCard from '$lib/components/CourseCard.svelte';
    import { getStudentCourses, enroll, type Course } from '$lib/api';

    let courses: Course[] = [];
    let loadingId: number | null = null;
    let errorMessage = '';
    let initialLoading = true;

    const studentId: number = Number($page.params.id ?? 0);

    async function loadCourses() {
        initialLoading = true;
        errorMessage = '';

        try {
            courses = await getStudentCourses(studentId);
        } catch (e) {
            errorMessage =
                e instanceof Error ? e.message : 'Failed to load courses';
        } finally {
            initialLoading = false;
        }
    }

    async function handleBuy(courseId: number) {
        loadingId = courseId;
        errorMessage = '';

        try {
            await enroll(studentId, courseId, 30);
            await loadCourses();
        } catch (e) {
            errorMessage =
                e instanceof Error ? e.message : 'Enrollment failed';
        } finally {
            loadingId = null;
        }
    }

    onMount(loadCourses);
</script>

<svelte:head>
    <title>Курсы студента {studentId}</title>
</svelte:head>

<main class="page">
    <h1 class="page__title">Курсы студента {studentId}</h1>

    {#if initialLoading}
        <p>Загрузка…</p>
    {:else}
        {#if courses.length === 0}
            <p>Курсов нет.</p>
        {:else}
            <ul class="page__list">
                {#each courses as course (course.id)}
                    <li>
                        <CourseCard
                            {course}
                            loading={loadingId === course.id}
                            onBuy={handleBuy}
                        />
                    </li>
                {/each}
            </ul>
        {/if}
    {/if}

    {#if errorMessage}
        <div class="toast toast--error">
            {errorMessage}
        </div>
    {/if}
</main>

<style>
    .page {
        max-width: 640px;
        margin: 2rem auto;
        padding: 0 1rem;
        font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI',
        sans-serif;
        position: relative;
    }

    .page__title {
        font-size: 1.6rem;
        margin: 0 0 1rem;
    }

    .page__list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .toast {
        position: fixed;
        right: 1.5rem;
        bottom: 1.5rem;
        padding: 0.75rem 1rem;
        border-radius: 8px;
        font-size: 0.9rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.12);
        max-width: 260px;
    }

    .toast--error {
        background-color: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
    }
</style>
