<?php

use Filament\Tests\Fixtures\Models\User;
use Filament\Tests\TestCase;
use Illuminate\Support\Facades\Artisan;

uses(TestCase::class);

beforeEach(function (): void {
    Artisan::call('filament:assets');
});

it('does not revert typed field state when the `getUploadedFiles()` response is delayed', function (): void {
    $this->actingAs(User::factory()->create());

    $page = visit('/file-upload-async-snapshot-browser-test');

    // Start a getUploadedFiles() call whose response is held back by the
    // page for 3 seconds (see the fixture view). Type into both fields
    // while that response is still in flight: the onBlur field commits
    // when focus moves to the eager field, and the eager field commits as
    // it is typed into.
    $page->script(<<<'JS'
        const wrapper = document.querySelector('[data-testid="attachment-upload"]')
        const component = Alpine.$data(wrapper.querySelector('[x-data]') ?? wrapper)

        window.__delayUploadedFiles = true
        component.getUploadedFiles()
        JS);

    $page->type('[data-testid="blurred-input"]', 'typed before blur')
        ->click('[data-testid="eager-input"]')
        ->type('[data-testid="eager-input"]', 'typed eagerly');

    // Give the delayed response time to land and be applied.
    sleep(5);

    $page->assertValue('[data-testid="blurred-input"]', 'typed before blur')
        ->assertValue('[data-testid="eager-input"]', 'typed eagerly');
});
