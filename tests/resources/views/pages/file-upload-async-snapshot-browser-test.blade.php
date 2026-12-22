<x-filament-panels::page>
    <script>
        // When the test sets window.__delayUploadedFiles, hold the response
        // of the next Livewire request that carries a getUploadedFiles call
        // for 3 seconds, so the test can type into the form while that
        // response is still in flight.
        const originalFetch = window.fetch

        window.fetch = async (...args) => {
            const response = await originalFetch(...args)

            const body = args[1]?.body

            if (window.__delayUploadedFiles && typeof body === 'string' && body.includes('getUploadedFiles')) {
                window.__delayUploadedFiles = false

                await new Promise((resolve) => setTimeout(resolve, 3000))
            }

            return response
        }

        document.addEventListener('FilePond:init', ({ detail, target }) => {
            // Pest Browser's HTTP server doesn't pass multipart files to Laravel.
            detail.pond.setOptions({ instantUpload: false })
            target.dataset.testid = 'filepond'
        })
    </script>

    <form wire:submit="save">
        {{ $this->form }}
        <x-filament::button type="submit">Save</x-filament::button>
    </form>
</x-filament-panels::page>
