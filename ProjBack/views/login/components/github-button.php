
<?php

$githubButtonText = $githubButtonText ?? 'Continuar con GitHub';
?>

<div class="mt-5">
    <div class="mb-4 flex items-center gap-4">
        <div class="h-px flex-1 bg-gray-300"></div>
        <span class="text-sm text-gray-500">O también</span>
        <div class="h-px flex-1 bg-gray-300"></div>
    </div>

    <a
        href="controller/AuthController.php?accion=github"
        class="flex w-full items-center justify-center gap-3 rounded-md border border-black bg-white px-4 py-3 text-sm font-medium text-black transition-colors hover:bg-gray-100 focus-visible:outline-3 focus-visible:outline-offset-4 focus-visible:outline-[#A16D0D]"
        aria-label="<?= htmlspecialchars($githubButtonText, ENT_QUOTES, 'UTF-8') ?>">

        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            class="h-5 w-5"
            fill="currentColor"
            aria-hidden="true">
            <path d="M12 .5a12 12 0 0 0-3.79 23.39c.6.11.82-.26.82-.58v-2.23c-3.34.73-4.04-1.42-4.04-1.42-.55-1.39-1.33-1.76-1.33-1.76-1.09-.75.08-.74.08-.74 1.2.09 1.83 1.23 1.83 1.23 1.07 1.83 2.8 1.3 3.49.99.11-.78.42-1.3.76-1.6-2.67-.3-5.47-1.34-5.47-5.95 0-1.31.47-2.38 1.23-3.22-.12-.3-.53-1.52.12-3.17 0 0 1-.32 3.3 1.23a11.5 11.5 0 0 1 6 0c2.29-1.55 3.29-1.23 3.29-1.23.66 1.65.25 2.87.13 3.17.77.84 1.23 1.91 1.23 3.22 0 4.62-2.8 5.64-5.48 5.94.43.37.81 1.1.81 2.22v3.3c0 .32.22.69.83.57A12 12 0 0 0 12 .5Z"/>
        </svg>

        <?= htmlspecialchars($githubButtonText, ENT_QUOTES, 'UTF-8') ?>
    </a>
</div>
