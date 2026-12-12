<?php

namespace Database\Seeders;

use App\Models\AboutCompany;
use App\Models\BusinessArea;
use App\Models\HeroSlide;
use App\Models\Media;
use App\Models\Menu;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\QualityCommitment;
use App\Models\Service;
use App\Models\Setting;
use App\Services\HeroSlideEditor;
use App\Services\MediaService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Adds clearly identified local-only sample copy so the implemented public pages
 * can be reviewed before the owner supplies final translations and imagery.
 */
class LocalDesignPreviewSeeder extends Seeder
{
    private const LOCAL_PREVIEW_SOURCE = 'Local design preview seed: existing approved industry reference';

    private const MARKER_FA = 'نمونهٔ پیش‌نمایش طراحی است؛ اطلاعات واقعی شرکت نیست.';

    private const MARKER_PS = 'دا د ډیزاین د مخکتنې نمونه ده؛ د شرکت ریښتیني معلومات نه دي.';

    private const MARKER_EN = 'Design preview sample; this is not verified company information.';

    public function run(): void
    {
        $this->guardTarget();

        foreach ([
            'settings', 'media', 'hero_slides', 'about_companies', 'business_areas',
            'services', 'product_categories', 'products', 'quality_commitments', 'menus', 'menu_items',
        ] as $table) {
            if (! Schema::hasTable($table)) {
                throw new RuntimeException("Local design preview stopped: required table [{$table}] is missing. Apply the approved project migrations first.");
            }
        }

        $image = $this->previewImage();

        $vialImage = $this->previewProductImage('medicine-vials.jpg', [
            'fa' => 'نمونهٔ تصویری ویال و قرص؛ محصول مشخص‌شده‌ای نیست.',
            'ps' => 'د ویال او ګولیو بېلګه‌ییز انځور؛ کوم ځانګړی محصول نه ښيي.',
            'en' => 'Sample photo of vials and tablets; it does not depict a specified product.',
        ]);
        $tabletImage = $this->previewProductImage('medicine-tablets.jpg', [
            'fa' => 'نمونهٔ تصویری داروهای گوناگون؛ محصول مشخص‌شده‌ای نیست.',
            'ps' => 'د بېلابېلو درملو بېلګه‌ییز انځور؛ کوم ځانګړی محصول نه ښيي.',
            'en' => 'Sample photo of assorted medicines; it does not depict a specified product.',
        ]);
        $pharmacyImage = $this->previewProductImage('medicine-pharmacy.jpg', [
            'fa' => 'نمونهٔ تصویری داروخانه؛ محصول مشخص‌شده‌ای نیست.',
            'ps' => 'د درملتون بېلګه‌ییز انځور؛ کوم ځانګړی محصول نه ښيي.',
            'en' => 'Sample pharmacy photo; it does not depict a specified product.',
        ]);

        DB::transaction(function () use ($image, $vialImage, $tabletImage, $pharmacyImage): void {
            $settings = Setting::query()->findOrFail(Setting::ID);
            $this->seedSettings($settings);
            $this->seedAbout($image);
            $this->seedBusinessAreas($image);
            $this->seedServices($image);
            $this->seedCatalog($image, $vialImage, $tabletImage, $pharmacyImage);
            $this->seedQuality($image);
            $this->seedHero($image);
            $this->seedMenus();
        }, 3);

        $this->command?->info('Local design preview content is ready. Sample text is explicitly labelled; existing non-empty content was preserved.');
    }

    private function guardTarget(): void
    {
        $connection = config('database.connections.'.config('database.default'));

        if (app()->environment() !== 'local'
            || app()->configurationIsCached()
            || config('database.default') !== 'mysql'
            || ($connection['driver'] ?? null) !== 'mysql'
            || ! in_array($connection['host'] ?? null, ['127.0.0.1', 'localhost', '::1'], true)
            || (string) ($connection['port'] ?? '') !== '3306'
            || ($connection['database'] ?? null) !== 'asoudanegar'
            || filled($connection['url'] ?? null)) {
            throw new RuntimeException('Local design preview seeding is allowed only with uncached local MySQL configuration for asoudanegar on loopback port 3306, without a connection URL.');
        }

        $identity = DB::selectOne('SELECT DATABASE() AS schema_name, VERSION() AS server_version');
        if (($identity->schema_name ?? null) !== 'asoudanegar'
            || ! str_contains((string) ($identity->server_version ?? ''), 'MariaDB')) {
            throw new RuntimeException('Local design preview seeding stopped because the live database identity is not the expected MariaDB schema.');
        }
    }

    private function previewImage(): Media
    {
        $image = Media::query()->where('source', self::LOCAL_PREVIEW_SOURCE)->first();
        if ($image) {
            if ($image->deletion_started_at || ! Storage::disk('media')->exists($image->path)) {
                throw new RuntimeException('The local design preview image record exists but its file is unavailable; repair it in the Media Library before re-running the seeder.');
            }

            return $image;
        }

        $path = public_path('assets/frontend/images/industry-1200.jpg');
        if (! is_file($path)) {
            throw new RuntimeException('The existing local industry reference image is missing; no replacement or external image will be downloaded.');
        }

        $upload = new UploadedFile($path, 'design-preview-industry.jpg', 'image/jpeg', UPLOAD_ERR_OK, true);

        return app(MediaService::class)->store($upload, [
            'alt_fa' => 'تصویر مرجع موجود برای پیش‌نمایش طراحی؛ تصویر محصول یا مدرک واقعی نیست.',
            'alt_ps' => 'د ډیزاین مخکتنې لپاره موجوده مرجع انځور؛ د محصول یا سند انځور نه دی.',
            'alt_en' => 'Existing reference image for a design preview; not a product or credential image.',
            'source' => self::LOCAL_PREVIEW_SOURCE,
            'license' => 'Existing project reference asset; no additional license claim.',
            'focal_x' => 50,
            'focal_y' => 50,
        ]);
    }

    private function previewProductImage(string $filename, array $alt): Media
    {
        $source = 'Owner-supplied design preview image: '.$filename;
        $image = Media::query()->where('source', $source)->first();

        if ($image) {
            if ($image->deletion_started_at || ! Storage::disk('media')->exists($image->path)) {
                throw new RuntimeException("The local preview image [{$filename}] exists in the library but its file is unavailable.");
            }

            return $image;
        }

        $path = database_path('seeders/assets/products/'.$filename);
        if (! is_file($path)) {
            throw new RuntimeException("The owner-supplied local preview image [{$filename}] is missing.");
        }

        $upload = new UploadedFile($path, $filename, 'image/jpeg', UPLOAD_ERR_OK, true);

        return app(MediaService::class)->store($upload, [
            'alt_fa' => $alt['fa'],
            'alt_ps' => $alt['ps'],
            'alt_en' => $alt['en'],
            'source' => $source,
            'license' => 'Supplied by the site owner; no additional rights claim.',
            'focal_x' => 50,
            'focal_y' => 50,
        ]);
    }

    private function seedSettings(Setting $settings): void
    {
        foreach (['company_name', 'slogan', 'description', 'activities_heading', 'activities_intro', 'services_heading', 'services_intro', 'quality_heading', 'quality_intro', 'contact_heading', 'contact_intro', 'business_hours', 'footer_quick_heading', 'footer_business_heading', 'footer_contact_heading', 'footer_copyright', 'seo_title', 'seo_description'] as $field) {
            $copy = $this->settingsCopy($field);
            if ($copy) {
                $this->fillLocalizedGroup($settings, $field, $copy);
            }
        }

        if (collect(['quality_heading_fa', 'quality_heading_ps', 'quality_heading_en'])->every(fn (string $field) => blank($settings->{$field}))) {
            $settings->quality_visible = true;
        }

        $settings->save();
    }

    private function settingsCopy(string $field): ?array
    {
        return match ($field) {
            'company_name' => ['fa' => 'شرکت آسوده نگار', 'ps' => 'د آسوده نگار شرکت', 'en' => 'Asouda Negar Trading Company'],
            'slogan' => ['fa' => 'شعار شرکت — پیش‌نمایش طراحی', 'ps' => 'د شرکت شعار — د ډیزاین مخکتنه', 'en' => 'Company slogan — design preview'],
            'description' => ['fa' => 'معرفی نمونه برای نمایش چیدمان وب‌سایت؛ اطلاعات واقعی شرکت را مدیر وارد می‌کند.', 'ps' => 'د وېب‌سایټ د ترتیب لپاره نمونه‌ییزه پېژندنه؛ د شرکت ریښتیني معلومات به مدیر ورزیات کړي.', 'en' => 'Sample website copy; an administrator must enter verified company information.'],
            'activities_heading' => ['fa' => 'فعالیت‌ها — '.self::MARKER_FA, 'ps' => 'فعالیتونه — '.self::MARKER_PS, 'en' => 'Activities — '.self::MARKER_EN],
            'activities_intro' => ['fa' => 'چیدمان نمونه برای معرفی حوزه‌های کاری. '.self::MARKER_FA, 'ps' => 'د کاري برخو د پېژندنې نمونه‌ییز ترتیب. '.self::MARKER_PS, 'en' => 'Sample layout for introducing business areas. '.self::MARKER_EN],
            'services_heading' => ['fa' => 'خدمات — '.self::MARKER_FA, 'ps' => 'خدمتونه — '.self::MARKER_PS, 'en' => 'Services — '.self::MARKER_EN],
            'services_intro' => ['fa' => 'این متن فقط برای دیدن چیدمان صفحه است و شرح خدمت تأییدشده نیست.', 'ps' => 'دا متن یوازې د پاڼې د ترتیب د کتلو لپاره دی او د تایید شوي خدمت تشریح نه ده.', 'en' => 'This copy is only for reviewing the page layout, not a verified service description.'],
            'quality_heading' => ['fa' => 'کیفیت — نمونهٔ طراحی', 'ps' => 'کیفیت — د ډیزاین نمونه', 'en' => 'Quality — design preview'],
            'quality_intro' => ['fa' => 'بخش نمایشی برای بررسی چیدمان؛ هیچ گواهی یا ادعای کیفیت را تأیید نمی‌کند.', 'ps' => 'د ترتیب د کتلو نمونه‌ییزه برخه؛ هېڅ سند یا د کیفیت ادعا نه تاییدوي.', 'en' => 'A layout preview only; it does not verify any certificate or quality claim.'],
            'contact_heading' => ['fa' => 'با ما در تماس شوید — پیش‌نمایش', 'ps' => 'له موږ سره اړیکه — مخکتنه', 'en' => 'Contact — design preview'],
            'contact_intro' => ['fa' => 'فرم و چیدمان اطلاعات تماس در این نسخه نمونه است. اطلاعات تماس واقعی را مدیر سایت وارد می‌کند.', 'ps' => 'په دې نسخه کې د اړیکې فورمه او ترتیب نمونه‌ییز دي. د اړیکې ریښتیني معلومات به د سایټ مدیر ورزیات کړي.', 'en' => 'The contact form and layout are samples. A site administrator must add verified contact details.'],
            'business_hours' => ['fa' => 'ساعات کاری نمونه — پیش از استفاده باید تأیید شود.', 'ps' => 'نمونه‌ییز کاري ساعتونه — د کارولو مخکې باید تایید شي.', 'en' => 'Sample business hours — verify before use.'],
            'footer_quick_heading' => ['fa' => 'پیوندهای نمونه', 'ps' => 'نمونه‌ییزې اړیکې', 'en' => 'Preview links'],
            'footer_business_heading' => ['fa' => 'بخش‌های نمونه', 'ps' => 'نمونه‌ییزې برخې', 'en' => 'Preview sections'],
            'footer_contact_heading' => ['fa' => 'تماس — نمونه', 'ps' => 'اړیکه — نمونه', 'en' => 'Contact — preview'],
            'footer_copyright' => ['fa' => 'پیش‌نمایش محلی طراحی؛ محتوای نمونه و تأییدنشده.', 'ps' => 'د ډیزاین سیمه‌ییزه مخکتنه؛ نمونه‌ییز او ناتایید شوی منځپانګه.', 'en' => 'Local design preview; sample and unverified content.'],
            'seo_title' => ['fa' => 'پیش‌نمایش طراحی آسوده‌نگار', 'ps' => 'د آسوده‌نگار د ډیزاین مخکتنه', 'en' => 'Asouda Negar design preview'],
            'seo_description' => ['fa' => 'نسخهٔ نمونه برای بررسی طراحی وب‌سایت؛ اطلاعات واقعی باید تأیید و جایگزین شود.', 'ps' => 'د وېب‌سایټ د ډیزاین کتلو نمونه؛ ریښتیني معلومات باید تایید او ځای پر ځای شي.', 'en' => 'A website design preview. Verified company information must replace this sample.'],
            default => null,
        };
    }

    private function seedAbout(Media $image): void
    {
        $about = AboutCompany::query()->findOrFail(AboutCompany::ID);
        if ($this->hasLocalizedContent($about, array_keys(AboutCompany::FIELDS))) {
            return;
        }

        $about->fill([
            'eyebrow_fa' => 'پیش‌نمایش طراحی', 'eyebrow_ps' => 'د ډیزاین مخکتنه', 'eyebrow_en' => 'Design preview',
            'heading_fa' => 'دربارهٔ شرکت — نمونه', 'heading_ps' => 'د شرکت په اړه — نمونه', 'heading_en' => 'About the company — sample',
            'introduction_fa' => 'این متن نمونه فقط برای نمایش چیدمان است و شرح تأییدشدهٔ شرکت نیست. '.self::MARKER_FA,
            'introduction_ps' => 'دا نمونه‌ییز متن یوازې د ترتیب د ښودلو لپاره دی او د شرکت تایید شوی بیان نه دی. '.self::MARKER_PS,
            'introduction_en' => 'This sample copy only demonstrates the layout and is not an approved company description. '.self::MARKER_EN,
            'description_fa' => self::MARKER_FA, 'description_ps' => self::MARKER_PS, 'description_en' => self::MARKER_EN,
            'mission_fa' => 'نمونهٔ طراحی؛ مأموریت واقعی شرکت باید توسط مدیر تأیید شود.',
            'mission_ps' => 'د ډیزاین نمونه؛ د شرکت ریښتینی ماموریت باید د مدیر له خوا تایید شي.',
            'mission_en' => 'Design sample; the company’s actual mission must be approved by its administrator.',
            'vision_fa' => 'نمونهٔ طراحی؛ چشم‌انداز واقعی شرکت باید توسط مدیر تأیید شود.',
            'vision_ps' => 'د ډیزاین نمونه؛ د شرکت ریښتینی لیدلوری باید د مدیر له خوا تایید شي.',
            'vision_en' => 'Design sample; the company’s actual vision must be approved by its administrator.',
            'values_fa' => 'نمونهٔ طراحی؛ ارزش‌های واقعی شرکت باید توسط مدیر تأیید شود.',
            'values_ps' => 'د ډیزاین نمونه؛ د شرکت ریښتیني ارزښتونه باید د مدیر له خوا تایید شي.',
            'values_en' => 'Design sample; the company’s actual values must be approved by its administrator.',
            'primary_image_id' => $image->id, 'is_published' => true, 'is_visible' => true,
        ])->save();
    }

    private function seedBusinessAreas(Media $image): void
    {
        $examples = [
            ['manufacturing', 'تولید', 'تولید', 'Manufacturing'],
            ['import', 'واردات', 'واردات', 'Import'],
            ['export', 'صادرات', 'صادرات', 'Export'],
        ];

        foreach ($examples as [$key, $fa, $ps, $en]) {
            $marker = ['fa' => self::MARKER_FA, 'ps' => self::MARKER_PS, 'en' => self::MARKER_EN];
            BusinessArea::query()->firstOrCreate(['slug_en' => 'design-preview-'.$key], [
                'title_fa' => $fa.' — نمونهٔ پیش‌نمایش', 'title_ps' => $ps.' — د مخکتنې نمونه', 'title_en' => $en.' — preview sample',
                'summary_fa' => $marker['fa'], 'summary_ps' => $marker['ps'], 'summary_en' => $marker['en'],
                'description_fa' => 'محتوای نمایشی برای بررسی چیدمان؛ این فعالیت برای شرکت تأیید نشده است. '.$marker['fa'],
                'description_ps' => 'د ترتیب د کتلو لپاره نمونه‌ییز منځپانګه؛ دا فعالیت د شرکت لپاره نه دی تایید شوی. '.$marker['ps'],
                'description_en' => 'Sample layout copy; this activity has not been verified for the company. '.$marker['en'],
                'slug_fa' => 'pishnamayesh-'.$key, 'slug_ps' => 'maktina-'.$key,
                'primary_image_id' => $image->id, 'display_order' => ['manufacturing' => 1, 'import' => 2, 'export' => 3][$key],
                'is_published' => true, 'show_on_homepage' => true,
            ]);
        }
    }

    private function seedServices(Media $image): void
    {
        Service::query()->firstOrCreate(['slug_en' => 'design-preview-sample-service'], [
            'title_fa' => 'خدمت نمونه — پیش‌نمایش طراحی', 'title_ps' => 'نمونه‌ییز خدمت — د ډیزاین مخکتنه', 'title_en' => 'Sample service — design preview',
            'summary_fa' => self::MARKER_FA, 'summary_ps' => self::MARKER_PS, 'summary_en' => self::MARKER_EN,
            'description_fa' => 'این مورد فقط برای نمایش شکل صفحه است و خدمت واقعی یا تأییدشده نیست. '.self::MARKER_FA,
            'description_ps' => 'دا مورد یوازې د پاڼې د بڼې د ښودلو لپاره دی او ریښتینی یا تایید شوی خدمت نه دی. '.self::MARKER_PS,
            'description_en' => 'This item only demonstrates the page layout; it is not an actual or approved service. '.self::MARKER_EN,
            'slug_fa' => 'khidmat-namuna-pishnamayesh', 'slug_ps' => 'khidmat-namuna-maktina',
            'image_id' => $image->id, 'display_order' => 1, 'is_published' => true, 'show_on_homepage' => true,
        ]);
    }

    private function seedCatalog(Media $image, Media $vialImage, Media $tabletImage, Media $pharmacyImage): ProductCategory
    {
        $category = ProductCategory::query()->firstOrCreate(['slug_en' => 'design-preview-category'], [
            'name_fa' => 'دستهٔ نمونه — پیش‌نمایش طراحی', 'name_ps' => 'نمونه‌ییزه کټګوري — د ډیزاین مخکتنه', 'name_en' => 'Sample category — design preview',
            'description_fa' => 'این دسته فقط برای نمایش طراحی فهرست است؛ محصول واقعی ندارد. '.self::MARKER_FA,
            'description_ps' => 'دا کټګوري یوازې د لړلیک د ډیزاین لپاره ده؛ ریښتینی محصول نه لري. '.self::MARKER_PS,
            'description_en' => 'This category only demonstrates the catalog design and does not represent real products. '.self::MARKER_EN,
            'slug_fa' => 'daste-namuna-pishnamayesh', 'slug_ps' => 'namuna-katgori-maktina',
            'image_id' => $image->id, 'display_order' => 1, 'is_published' => true,
        ]);

        Product::query()->firstOrCreate(['slug_en' => 'design-preview-sample-item'], [
            'name_fa' => 'محصول نمونه — واقعی نیست', 'name_ps' => 'نمونه‌ییز محصول — ریښتینی نه دی', 'name_en' => 'Sample item — not a real product',
            'summary_fa' => self::MARKER_FA, 'summary_ps' => self::MARKER_PS, 'summary_en' => self::MARKER_EN,
            'description_fa' => 'فقط برای نمایش ظاهر کارت محصول است. نام، ترکیب و مشخصات محصولی را بیان نمی‌کند. '.self::MARKER_FA,
            'description_ps' => 'یوازې د محصول د کارت د بڼې ښودلو لپاره دی. د کوم محصول نوم، ترکیب یا ځانګړتیا نه بیانوي. '.self::MARKER_PS,
            'description_en' => 'Only for demonstrating the product card. It does not identify or describe any real product or specification. '.self::MARKER_EN,
            'slug_fa' => 'mahsool-namuna-pishnamayesh', 'slug_ps' => 'namuna-mahsool-maktina',
            'category_id' => $category->id, 'image_id' => $image->id, 'display_order' => 1,
            'is_published' => true, 'is_featured' => false, 'show_on_homepage' => true,
        ]);

        foreach ([
            [
                'slug' => 'design-preview-sample-vials',
                'image' => $vialImage,
                'display_order' => 2,
                'name' => ['fa' => 'نمونهٔ ویال دارویی — محصول واقعی نیست', 'ps' => 'د درملو د ویال نمونه — واقعي محصول نه دی', 'en' => 'Sample vial product — not real'],
                'summary' => ['fa' => 'متن و تصویر نمونه برای نمایش کاتالوگ؛ این مورد محصول واقعی شرکت نیست.', 'ps' => 'د کټلاګ د ښودلو لپاره بېلګه‌ییز متن او انځور؛ دا د شرکت واقعي محصول نه دی.', 'en' => 'Sample catalog text and image; this is not an actual company product.'],
                'description' => ['fa' => 'این مورد فقط برای نمایش چیدمان کاتالوگ ساخته شده است. نام، ترکیب، دوز، سازنده و مشخصات واقعی را نشان نمی‌دهد.', 'ps' => 'دا توکی یوازې د کټلاګ د بڼې ښودلو لپاره جوړ شوی. نوم، ترکیب، دوز، جوړوونکی او رښتیني مشخصات نه ښيي.', 'en' => 'This entry exists only to demonstrate the catalog layout. It does not state a real name, ingredient, dose, manufacturer, or specification.'],
            ],
            [
                'slug' => 'design-preview-sample-tablets',
                'image' => $tabletImage,
                'display_order' => 3,
                'name' => ['fa' => 'نمونهٔ قرص دارویی — محصول واقعی نیست', 'ps' => 'د درملو د ګولیو نمونه — واقعي محصول نه دی', 'en' => 'Sample tablet product — not real'],
                'summary' => ['fa' => 'نمونهٔ تصویری و متنی برای پیش‌نمایش؛ محصول یا مشخصات واقعی را معرفی نمی‌کند.', 'ps' => 'د مخکتنې لپاره بېلګه‌ییز انځور او متن؛ واقعي محصول یا مشخصات نه پېژني.', 'en' => 'Illustrative copy and photo for preview; no real product or specification is represented.'],
                'description' => ['fa' => 'این نمونه برای بررسی نمایش کارت و صفحهٔ محصول است. هیچ ادعایی دربارهٔ ترکیب، قدرت، کاربرد یا تولیدکننده ندارد.', 'ps' => 'دا نمونه د محصول د کارت او پاڼې د کتلو لپاره دی. د ترکیب، قوت، کارونې یا تولیدوونکي په اړه ادعا نه لري.', 'en' => 'This sample is for reviewing the product card and detail page. It makes no claim about ingredients, strength, use, or manufacturer.'],
            ],
            [
                'slug' => 'design-preview-sample-pharmacy',
                'image' => $pharmacyImage,
                'display_order' => 4,
                'name' => ['fa' => 'محصول داروخانه — نمونه، واقعی نیست', 'ps' => 'د درملتون محصول — نمونه، واقعي نه دی', 'en' => 'Pharmacy product — sample, not real'],
                'summary' => ['fa' => 'متن و تصویر نمونه برای پیش‌نمایش کاتالوگ؛ محصول مشخصی را معرفی نمی‌کند.', 'ps' => 'د کټلاګ د مخکتنې لپاره بېلګه‌ییز متن او انځور؛ کوم ځانګړی محصول نه پېژني.', 'en' => 'Sample text and photo for the catalog preview; no specific product is represented.'],
                'description' => ['fa' => 'این ورودی فقط برای نمایش صفحهٔ محصول است و نام، ترکیب، دوز، کاربرد یا مشخصات محصول واقعی را بیان نمی‌کند.', 'ps' => 'دا توکی یوازې د محصول د پاڼې د ښودلو لپاره دی او د رښتیني محصول نوم، ترکیب، دوز، کارونه یا مشخصات نه بیانوي.', 'en' => 'This entry is only for displaying the product page. It does not state a real product name, ingredient, dose, use, or specification.'],
            ],
        ] as $sample) {
            $localized = [];
            foreach (['fa', 'ps', 'en'] as $locale) {
                $marker = match ($locale) {
                    'fa' => self::MARKER_FA,
                    'ps' => self::MARKER_PS,
                    default => self::MARKER_EN,
                };
                $localized['name_'.$locale] = $sample['name'][$locale];
                $localized['summary_'.$locale] = $sample['summary'][$locale].' '.$marker;
                $localized['description_'.$locale] = $sample['description'][$locale].' '.$marker;
                $localized['slug_'.$locale] = $sample['slug'].'-'.$locale;
            }

            Product::query()->firstOrCreate(['slug_en' => $sample['slug'].'-en'], [
                ...$localized,
                'category_id' => $category->id,
                'image_id' => $sample['image']->id,
                'display_order' => $sample['display_order'],
                'is_published' => true,
                'is_featured' => false,
                'show_on_homepage' => true,
            ]);
        }

        return $category;
    }

    private function seedQuality(Media $image): void
    {
        QualityCommitment::query()->firstOrCreate(['title_en' => 'Design preview sample — not a quality claim'], [
            'title_fa' => 'نمونهٔ طراحی — ادعای کیفیت نیست',
            'title_ps' => 'د ډیزاین نمونه — د کیفیت ادعا نه ده',
            'description_fa' => 'این متن فقط نمونهٔ چیدمان است و هیچ فرایند یا گواهی کیفیت را تأیید نمی‌کند.',
            'description_ps' => 'دا متن یوازې د ترتیب نمونه ده او هېڅ بهیر یا د کیفیت سند نه تاییدوي.',
            'description_en' => 'This layout sample does not verify any process or quality credential.',
            'image_id' => $image->id, 'is_certificate' => false, 'certificate_approved' => false,
            'certificate_evidence' => null, 'is_published' => true, 'display_order' => 1,
        ]);
    }

    private function seedHero(Media $image): void
    {
        $headline = 'Design preview — sample content';
        if (HeroSlide::query()->where('headline_en', $headline)->exists() || HeroSlide::query()->published()->count() >= count(HeroSlide::SLOTS)) {
            return;
        }

        app(HeroSlideEditor::class)->save(null, [
            'headline_fa' => 'پیش‌نمایش طراحی — محتوای نمونه',
            'headline_ps' => 'د ډیزاین مخکتنه — نمونه‌ییز منځپانګه',
            'headline_en' => $headline,
            'subtitle_fa' => 'نسخهٔ آزمایشی برای دیدن ظاهر وب‌سایت',
            'subtitle_ps' => 'د وېب‌سایټ د بڼې د کتلو لپاره نمونه‌ییزه نسخه',
            'subtitle_en' => 'A sample for reviewing the website design',
            'description_fa' => self::MARKER_FA, 'description_ps' => self::MARKER_PS, 'description_en' => self::MARKER_EN,
            'primary_label_fa' => 'دیدن بخش‌ها', 'primary_label_ps' => 'برخې وګورئ', 'primary_label_en' => 'Explore sections',
            'primary_type' => 'route', 'primary_destination' => BusinessArea::PAGE_ROUTE,
            'secondary_label_fa' => 'تماس', 'secondary_label_ps' => 'اړیکه', 'secondary_label_en' => 'Contact',
            'secondary_type' => 'route', 'secondary_destination' => 'frontend.contact',
            'desktop_image_id' => $image->id, 'mobile_image_id' => $image->id,
            'alignment' => 'start', 'overlay' => 65, 'sort_order' => 0,
        ], publish: true);
    }

    private function seedMenus(): void
    {
        $header = Menu::query()->where('location', Menu::HEADER)->first();
        if (! $header) {
            $header = Menu::query()->create(['identifier' => 'local-design-preview-header', 'location' => Menu::HEADER, 'is_active' => true]);
        }
        if (! $header->items()->exists()) {
            $this->addMenuItems($header, [
                ['خانه', 'کور', 'Home', 'route', 'frontend.home'],
                ['دربارهٔ ما', 'زموږ په اړه', 'About', 'route', AboutCompany::PAGE_ROUTE],
                ['فعالیت‌ها', 'فعالیتونه', 'Activities', 'route', BusinessArea::PAGE_ROUTE],
                ['خدمات', 'خدمتونه', 'Services', 'route', Service::PAGE_ROUTE],
                ['محصولات — نمونه', 'محصولات — نمونه', 'Products — sample', 'route', Product::PAGE_ROUTE],
                ['تماس', 'اړیکه', 'Contact', 'route', 'frontend.contact'],
            ]);
        }

        $footer = Menu::query()->where('location', Menu::FOOTER)->first();
        if (! $footer) {
            $footer = Menu::query()->create(['identifier' => 'local-design-preview-footer', 'location' => Menu::FOOTER, 'is_active' => true]);
        }
        if (! $footer->items()->exists()) {
            $this->addMenuItems($footer, [
                ['خانه', 'کور', 'Home', 'route', 'frontend.home'],
                ['فعالیت‌های نمونه', 'نمونه‌ییز فعالیتونه', 'Sample activities', 'route', BusinessArea::PAGE_ROUTE],
                ['تماس', 'اړیکه', 'Contact', 'route', 'frontend.contact'],
            ]);
        }
    }

    private function addMenuItems(Menu $menu, array $items): void
    {
        foreach ($items as $index => [$fa, $ps, $en, $type, $destination]) {
            $menu->items()->create([
                'label_fa' => $fa, 'label_ps' => $ps, 'label_en' => $en,
                'link_type' => $type, 'destination' => $destination,
                'sort_order' => $index + 1, 'is_active' => true,
                'new_window' => false, 'is_cta' => $destination === 'frontend.contact',
            ]);
        }
    }

    private function fillLocalizedGroup(Model $model, string $field, array $values): void
    {
        $columns = array_map(fn (string $locale) => $field.'_'.$locale, array_keys(config('locales.supported')));
        if (! collect($columns)->every(fn (string $column) => blank($model->getAttribute($column)))) {
            return;
        }

        foreach ($values as $locale => $value) {
            $model->setAttribute($field.'_'.$locale, $value);
        }
    }

    private function hasLocalizedContent(Model $model, array $fields): bool
    {
        foreach ($fields as $field) {
            foreach (array_keys(config('locales.supported')) as $locale) {
                if (filled($model->getAttribute($field.'_'.$locale))) {
                    return true;
                }
            }
        }

        return false;
    }
}
