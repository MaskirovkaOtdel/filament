<?php

namespace Filament\Tests\Fixtures\Pages;

use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class FileUploadAsyncSnapshotBrowserTest extends Page
{
    protected string $view = 'pages.file-upload-async-snapshot-browser-test';

    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedArrowUpTray;

    protected static bool $shouldRegisterNavigation = false;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'attachment' => ['existing-file' => 'existing.txt'],
        ]);
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->schema([
                FileUpload::make('attachment')
                    ->label('Attachment')
                    ->extraAttributes(['data-testid' => 'attachment-upload'])
                    ->multiple()
                    ->fetchFileInformation(false)
                    ->getUploadedFileUsing(static function (string $file): array {
                        return [
                            'name' => $file,
                            'size' => 0,
                            'type' => 'text/plain',
                            'url' => "https://cdn.example.com/{$file}?signature=" . Str::random(),
                        ];
                    }),
                TextInput::make('blurred')
                    ->label('Blurred')
                    ->live(onBlur: true)
                    ->extraInputAttributes(['data-testid' => 'blurred-input']),
                TextInput::make('eager')
                    ->label('Eager')
                    ->live()
                    ->extraInputAttributes(['data-testid' => 'eager-input']),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $this->form->getState();
    }
}
