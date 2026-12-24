<!--
    No <Head> title here on purpose: without one, the title callback in app.ts
    sets the tab title to the app name alone, so the name appears only once.
-->
<template>
    <a
        href="#main-content"
        class="sr-only rounded-md focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:flex focus:min-h-12 focus:items-center focus:border focus:border-input focus:bg-card focus:px-4 focus:text-primary"
    >
        Skip to main content
    </a>

    <main
        id="main-content"
        tabindex="-1"
        class="flex min-h-dvh flex-col items-center justify-center gap-6 px-4 py-12 text-center focus-visible:-outline-offset-2"
    >
        <img
            src="/logo.svg"
            alt="shodes"
            width="1235"
            height="801"
            class="h-auto w-full max-w-xs"
        />
        <h1 class="text-display font-semibold">shodes</h1>
        <p class="text-body text-muted-foreground">
            The project is set up and ready for development.
        </p>
    </main>
</template>
