<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Helpers\View;
use App\Repositories\BookRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\FaqRepository;
use App\Repositories\PackageRepository;
use App\Repositories\PartnerRepository;
use App\Repositories\SiteSettingRepository;
use App\Repositories\StepRepository;
use App\Repositories\TestimonialRepository;

class HomeController
{
    public function index(): void
    {
        $bookRepo = new BookRepository();
        $catRepo = new CategoryRepository();
        $packageRepo = new PackageRepository();
        $stepRepo = new StepRepository();
        $testiRepo = new TestimonialRepository();
        $partnerRepo = new PartnerRepository();
        $faqRepo = new FaqRepository();
        $settingRepo = new SiteSettingRepository();

        $featuredBooks = $bookRepo->findFeatured(6);
        $categories = $catRepo->allActive();
        $packages = $packageRepo->allActive();
        $steps = $stepRepo->allActive();
        $testimonials = $testiRepo->allActive();
        $partners = $partnerRepo->allActive();
        $faqs = array_slice($faqRepo->allActive(), 0, 6);
        $settings = $settingRepo->getAllAsMap();

        echo View::render('public/home', [
            'meta_title' => $settings['default_meta_title'] ?? 'Pustaka Cendekia Nusantara - Penerbit Buku Ilmiah & Akademik',
            'meta_description' => $settings['default_meta_description'] ?? 'Layanan penerbitan buku ber-ISBN resmi, jurnal ilmiah, dan katalog buku terlengkap.',
            'featuredBooks' => $featuredBooks,
            'categories' => $categories,
            'packages' => $packages,
            'steps' => $steps,
            'testimonials' => $testimonials,
            'partners' => $partners,
            'faqs' => $faqs,
            'settings' => $settings,
            'currentPage' => 'home'
        ]);
    }
}
