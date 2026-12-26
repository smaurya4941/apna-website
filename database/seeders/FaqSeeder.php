<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Service;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /** Runs on every deploy, so it only fills an empty table. */
    public function run(): void
    {
        if (Faq::query()->exists()) {
            return;
        }

        $faqs = [
            'How long does development typically take?' => 'A standard business website takes 2-4 weeks. An e-commerce platform takes 4-6 weeks, and custom software projects typically take 8-12 weeks from planning to launch.',
            'Will I be able to update the website myself?' => 'Yes, we build custom admin dashboards tailored specifically to your needs. You will be able to easily update text, images, blogs, and products without any coding knowledge.',
            'Do you provide ongoing support and maintenance?' => 'Yes! Launching the project is just the beginning. We offer ongoing support, maintenance, security updates, and performance monitoring to ensure your digital asset runs flawlessly.',
            'Do I own the code after the project is completed?' => 'Yes. Once the final invoice is paid, you retain 100% intellectual property rights and full ownership of the source code.',
            'Do you redesign existing websites?' => 'Absolutely. If your current website is outdated, slow, or not converting visitors into leads, we can completely overhaul the design and underlying technology while preserving your SEO rankings.',
            'How do we communicate during the project?' => 'We maintain transparent communication via email, WhatsApp, and weekly Google Meet/Zoom calls. You will always know exactly what is being worked on and the current status of your project.',
        ];

        $order = 0;

        foreach ($faqs as $question => $answer) {
            Faq::create(['question' => $question, 'answer' => $answer, 'sort_order' => ++$order]);
        }

        $services = Service::pluck('id', 'slug');

        foreach (require __DIR__.'/data/service-pages.php' as $slug => $page) {
            foreach (isset($services[$slug]) ? $page['faqs'] : [] as $question => $answer) {
                Faq::create(['service_id' => $services[$slug], 'question' => $question, 'answer' => $answer, 'sort_order' => ++$order]);
            }
        }
    }
}
