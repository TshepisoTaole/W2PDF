<?php

namespace App\Livewire\Pages;

use App\Services\WordToPdfConverter;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;
use Throwable;

#[Layout('layouts.app')]
#[Title('Word to PDF Converter')]
class HomePage extends Component
{
    use WithFileUploads;

    public ?TemporaryUploadedFile $wordFile = null;

    public ?string $downloadUrl = null;

    public ?string $downloadFileName = null;

    public ?string $statusMessage = null;

    public ?string $errorMessage = null;

    public ?string $generatedRelativePath = null;

    public function updatedWordFile(): void
    {
        $this->resetValidation('wordFile');
        $this->statusMessage = null;
        $this->errorMessage = null;
        $this->downloadUrl = null;
        $this->downloadFileName = null;
        $this->removeGeneratedPdf();
    }

    public function convert(WordToPdfConverter $converter): void
    {
        $this->errorMessage = null;
        $this->statusMessage = null;
        $this->downloadUrl = null;
        $this->downloadFileName = null;
        $this->removeGeneratedPdf();

        $validated = $this->validate([
            'wordFile' => [
                'required',
                'file',
                'max:12288',
                static function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! $value instanceof TemporaryUploadedFile) {
                        $fail('Please upload a valid Word document.');

                        return;
                    }

                    if (strtolower($value->getClientOriginalExtension()) !== 'docx') {
                        $fail('Only .docx Word files are supported.');
                    }
                },
            ],
        ], [
            'wordFile.required' => 'Please choose a Word document first.',
            'wordFile.file' => 'The uploaded file is invalid.',
            'wordFile.max' => 'The file is too large. The maximum allowed size is 12MB.',
        ]);

        /** @var TemporaryUploadedFile $uploadedFile */
        $uploadedFile = $validated['wordFile'];

        $sourceRelativePath = $uploadedFile->storeAs(
            'conversions/source',
            Str::uuid()->toString().'.docx',
            'local',
        );

        $cleanBaseName = Str::of(pathinfo($uploadedFile->getClientOriginalName(), PATHINFO_FILENAME))
            ->trim()
            ->replaceMatches('/[^A-Za-z0-9._-]/', '_')
            ->trim('_')
            ->value();

        if ($cleanBaseName === '') {
            $cleanBaseName = 'document';
        }

        $downloadName = $cleanBaseName.'_converted.pdf';
        $outputRelativePath = 'conversions/output/'.Str::uuid()->toString().'.pdf';

        $disk = Storage::disk('local');

        try {
            $converter->convertDocxToPdf(
                $disk->path($sourceRelativePath),
                $disk->path($outputRelativePath),
            );

            $this->generatedRelativePath = $outputRelativePath;
            $this->downloadFileName = $downloadName;
            $this->downloadUrl = URL::temporarySignedRoute(
                'pdf.download',
                now()->addMinutes(30),
                [
                    'file' => Crypt::encryptString($outputRelativePath),
                    'name' => $downloadName,
                ],
            );
            $this->statusMessage = 'Conversion complete. Your PDF is ready to download.';
        } catch (Throwable) {
            $this->errorMessage = 'We could not convert this file. Please upload a valid .docx document and try again.';
        } finally {
            $disk->delete($sourceRelativePath);
        }
    }

    public function selectedFileName(): ?string
    {
        return $this->wordFile?->getClientOriginalName();
    }

    public function clearFile(): void
    {
        $this->wordFile = null;
        $this->resetValidation('wordFile');
        $this->statusMessage = null;
        $this->errorMessage = null;
        $this->downloadUrl = null;
        $this->downloadFileName = null;
        $this->removeGeneratedPdf();
    }

    public function markDownloadStarted(): void
    {
        $this->wordFile = null;
        $this->resetValidation('wordFile');
        $this->errorMessage = null;
        $this->statusMessage = 'Download started. You can upload another document.';
        $this->downloadUrl = null;
        $this->downloadFileName = null;
        // The generated PDF file is removed after response send in the download route.
        $this->generatedRelativePath = null;
    }

    protected function removeGeneratedPdf(): void
    {
        if ($this->generatedRelativePath === null) {
            return;
        }

        $disk = Storage::disk('local');

        if ($disk->exists($this->generatedRelativePath)) {
            $disk->delete($this->generatedRelativePath);
        }

        $this->generatedRelativePath = null;
    }

    public function render()
    {
        return view('livewire.pages.home-page', [
            'selectedFileName' => $this->selectedFileName(),
        ]);
    }
}
