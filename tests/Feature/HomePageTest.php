<?php

namespace Tests\Feature;

use App\Livewire\Pages\HomePage;
use App\Services\WordToPdfConverter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_loads_converter_interface(): void
    {
        $response = $this->get('/');

        $response
            ->assertOk()
            ->assertSee('Upload your Word file and download a PDF in one flow.')
            ->assertSee('Convert to PDF');
    }

    public function test_convert_requires_word_file(): void
    {
        Livewire::test(HomePage::class)
            ->call('convert')
            ->assertHasErrors(['wordFile' => ['required']]);
    }

    public function test_convert_rejects_non_docx_file(): void
    {
        $file = UploadedFile::fake()->create('notes.txt', 10, 'text/plain');

        Livewire::test(HomePage::class)
            ->set('wordFile', $file)
            ->call('convert')
            ->assertHasErrors(['wordFile']);
    }

    public function test_successful_conversion_generates_download_link(): void
    {
        Storage::fake('local');

        $this->app->bind(WordToPdfConverter::class, function () {
            return new class extends WordToPdfConverter
            {
                public function convertDocxToPdf(string $sourcePath, string $targetPath): void
                {
                    $targetDirectory = dirname($targetPath);

                    if (! is_dir($targetDirectory)) {
                        mkdir($targetDirectory, 0777, true);
                    }

                    file_put_contents($targetPath, '%PDF-1.7 fake');
                }
            };
        });

        $component = Livewire::test(HomePage::class)
            ->set('wordFile', UploadedFile::fake()->create(
                'proposal.docx',
                30,
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ))
            ->call('convert')
            ->assertHasNoErrors()
            ->assertSet('errorMessage', null)
            ->assertSet('downloadFileName', 'proposal_converted.pdf')
            ->assertSet('statusMessage', 'Conversion complete. Your PDF is ready to download.');

        $downloadUrl = $component->get('downloadUrl');

        $this->assertIsString($downloadUrl);
        $this->assertStringContainsString('/downloads/pdf', $downloadUrl);

        $response = $this->get($downloadUrl);
        $response->assertOk();
        $response->assertHeader('content-disposition');
    }
}
