<?php

use App\Models\HeroSlide;
use App\Models\Setting;
use App\Services\MediaService;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

test('concurrent publication requests competing for the last slot leave exactly three published slides', function () {
    // The Integration suite can also run without the Feature suite's initial refresh.
    $this->artisan('migrate', ['--no-interaction' => true])->assertSuccessful();
    expect(HeroSlide::query()->published()->count())->toBe(0);

    $disk = Storage::fake('media');
    $service = app(MediaService::class);
    $slides = $images = $workers = [];
    $workerCode = <<<'PHP'
        require 'vendor/autoload.php';
        $test = new class('heroPublication') extends Tests\TestCase {};
        $app = $test->createApplication();
        $app['config']->set('filesystems.disks.media.root', $argv[2]);
        $slide = App\Models\HeroSlide::findOrFail((int) $argv[1]);
        echo "Ready\n";
        try {
            $app->make(App\Services\HeroSlideEditor::class)->save(
                $slide,
                Illuminate\Support\Arr::only($slide->getAttributes(), $slide->getFillable()),
                true,
            );
            echo "Published\n";
        } catch (Illuminate\Validation\ValidationException $exception) {
            if (! isset($exception->errors()['publish'])) {
                throw $exception;
            }
            echo "Limit reached\n";
        }
        PHP;

    try {
        foreach (range(1, 4) as $number) {
            $images[] = $image = $service->store(UploadedFile::fake()->image("hero-{$number}.png"), []);
            $data = ['desktop_image_id' => $image->id, 'primary_type' => 'route', 'primary_destination' => 'frontend.home'];
            foreach (['fa', 'ps', 'en'] as $locale) {
                foreach (['headline', 'subtitle', 'description', 'primary_label'] as $field) {
                    $data[$field.'_'.$locale] = 'Synthetic test content';
                }
            }
            $slides[] = $slide = HeroSlide::create($data);
            if ($number <= 2) {
                $slide->forceFill(['publication_slot' => $number])->save();
            }
        }

        DB::beginTransaction();
        Setting::query()->lockForUpdate()->findOrFail(Setting::ID);
        foreach (array_slice($slides, 2) as $slide) {
            $workers[] = $worker = new Process(
                [PHP_BINARY, '-r', $workerCode, (string) $slide->id, $disk->path('')],
                base_path(),
                ['APP_ENV' => 'testing'],
                timeout: 15,
            );
            $worker->start();
            expect($worker->waitUntil(fn ($type, $buffer) => $type === Process::OUT && str_contains($buffer, 'Ready')))
                ->toBeTrue();
        }
        DB::commit();

        $outcomes = [];
        foreach ($workers as $worker) {
            expect($worker->wait())->toBe(0);
            $outcomes[] = trim(str_replace('Ready', '', $worker->getOutput()));
        }
        sort($outcomes);
        expect($outcomes)->toBe(['Limit reached', 'Published'])
            ->and(HeroSlide::query()->published()->count())->toBe(3);

        $unpublished = HeroSlide::query()->whereKey(array_column($slides, 'id'))
            ->whereNull('publication_slot')->sole();
        foreach ([3, 4] as $invalidSlot) {
            expect(fn () => DB::table('hero_slides')->where('id', $unpublished->id)->update(['publication_slot' => $invalidSlot]))
                ->toThrow(QueryException::class);
        }
    } finally {
        foreach ($workers as $worker) {
            $worker->stop(0);
        }
        if (DB::transactionLevel() > 0) {
            DB::rollBack();
        }
        HeroSlide::query()->whereKey(array_column($slides, 'id'))->delete();
        foreach ($images as $image) {
            $service->delete($image);
        }
    }
});
