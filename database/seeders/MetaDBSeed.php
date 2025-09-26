<?php

namespace Database\Seeders;

use App\Enums\cronEnum;
use App\Enums\metaPageEnum;
use App\Models\Blog;
use App\Models\Meta;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MetaDBSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('metas')->truncate();
        Schema::enableForeignKeyConstraints();
        Meta::insert([
            [
                'title' => "Home Page ",
                "keyword" => "test content Keyword",
                "description" => "test content of description",
                "page" => metaPageEnum::Home->value,
                'canonical_url' => 'https://restumping.test/',
                'structured_data' => '<script type="application/ld+json">
                                        {
                                            "@context": "http://schema.org",
                                            "@type": "WebSite",
                                            "url": "https://restumping.test/",
                                            "name": "Your Website Name",
                                            "description": "Brief description of your website.",
                                            "publisher": {
                                                "@type": "Organization",
                                                "name": "Your Organization Name",
                                                "logo": {
                                                    "@type": "ImageObject",
                                                    "url": "URL_to_your_logo_image"
                                                }
                                            },
                                            "image": {
                                                "@type": "ImageObject",
                                                "url": "URL_to_your_main_image",
                                                "width": 1200,
                                                "height": 600
                                            }
                                        }
                                        </script>',
                "blog_id" => null,
                "image" => null,
                // "service_id" => null,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => "Reblocking",
                "keyword" => "test service 3 Keyword",
                "description" => "test service 3 of description",
                "page" => metaPageEnum::Service->value,


                'canonical_url' => 'https://restumping.test/',
                'structured_data' => '<script type="application/ld+json">
                                        {
                                            "@context": "https://schema.org",
                                            "@type": "Service",
                                            "serviceType": "Type of Service",
                                            "provider": {
                                                "@type": "Organization",
                                                "name": "Your Organization Name",
                                                "logo": {
                                                    "@type": "ImageObject",
                                                    "url": " "
                                                }
                                                },
                                                "description": "Description of the service",
                                                "url": "URL to the service page"
                                        }
                                        </script>',
                "blog_id" => null,
                "image" => null,
                // "service_id" => 3,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => "Underpinning",
                "keyword" => "test service 2 Keyword",
                "description" => "test service 2 of description",
                "page" => metaPageEnum::Service->value,

                'canonical_url' => 'https://restumping.test/',
                'structured_data' => '<script type="application/ld+json">
                                    {
                                        "@context": "https://schema.org",
                                        "@type": "Service",
                                        "serviceType": "Type of Service",
                                        "provider": {
                                            "@type": "Organization",
                                            "name": "Your Organization Name",
                                            "logo": {
                                                "@type": "ImageObject",
                                                "url": " "
                                            }
                                            },
                                            "description": "Description of the service",
                                            "url": "URL to the service page"
                                        }
                                        </script>',
                "blog_id" => null,
                "image" => null,
                // "service_id" => 2,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => "Levelling",
                "keyword" => "test service 1 Keyword",
                "description" => "test service 1 of description",
                "page" => metaPageEnum::Service->value,

                'canonical_url' => 'https://restumping.test/',
                'structured_data' => '<script type="application/ld+json">
                                    {
                                        "@context": "https://schema.org",
                                        "@type": "Service",
                                        "serviceType": "Type of Service",
                                        "provider": {
                                            "@type": "Organization",
                                            "name": "Your Organization Name",
                                            "logo": {
                                                "@type": "ImageObject",
                                                "url": " "
                                            }
                                            },
                                            "description": "Description of the service",
                                            "url": "URL to the service page"
                                        }
                                        </script>',
                "blog_id" => null,
                "image" => null,
                // "service_id" => 1,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => "blogs",
                "keyword" => "test blog  Keyword",
                "description" => "test blog  of description",
                "page" => metaPageEnum::Blog->value,
                'canonical_url' => 'https://restumping.test/',
                'structured_data' => '<script type="application/ld+json">
                                            {
                                                "@context": "https://schema.org",
                                                "@type": "Article",
                                                "headline": "",
                                                "image": "",
                                                "author": {
                                                    "@type": "",
                                                    "name": ""
                                                },
                                                "publisher": {
                                                    "@type": "Organization",
                                                    "name": "",
                                                    "logo": {
                                                        "@type": "ImageObject",
                                                        "url": ""
                                                    }
                                                },
                                                "datePublished": ""
                                            }
                                     </script>',
                "blog_id" => null,
                "image" => null,
                // "service_id" => null,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => 'looking-to-buy-a-house-what-you-need-consider-first',
                "keyword" => "test blog 1 Keyword",
                "description" => "test blog 1 of description",
                "page" => metaPageEnum::Blog->value,

                'canonical_url' => 'https://restumping.test/',
                'structured_data' => '<script type="application/ld+json">
                                            {
                                                "@context": "https://schema.org",
                                                "@type": "Article",
                                                "headline": "",
                                                "image": "",
                                                "author": {
                                                    "@type": "",
                                                    "name": ""
                                                },
                                                "publisher": {
                                                    "@type": "Organization",
                                                    "name": "",
                                                    "logo": {
                                                        "@type": "ImageObject",
                                                        "url": ""
                                                    }
                                                },
                                                "datePublished": ""
                                            }
                                     </script>',
                "blog_id" => 1,
                "image" => null,
                // "service_id" => null,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => 'quality-homes-need-quality-stumps',
                "keyword" => "test blog 2 Keyword",
                "description" => "test blog 2 of description",
                "page" => metaPageEnum::Blog->value,

                'canonical_url' => 'https://restumping.test/',
                'structured_data' => '<script type="application/ld+json">
                                            {
                                                "@context": "https://schema.org",
                                                "@type": "Article",
                                                "headline": "",
                                                "image": "",
                                                "author": {
                                                    "@type": "",
                                                    "name": ""
                                                },
                                                "publisher": {
                                                    "@type": "Organization",
                                                    "name": "",
                                                    "logo": {
                                                        "@type": "ImageObject",
                                                        "url": ""
                                                    }
                                                },
                                                "datePublished": ""
                                            }
                                     </script>',
                "blog_id" => 2,
                "image" => null,
                // "service_id" => null,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => 'levelling-a-home-when-is-it-required',
                "keyword" => "test blog 3 Keyword",
                "description" => "test blog 3 of description",
                "page" => metaPageEnum::Blog->value,

                'canonical_url' => 'https://restumping.test/',
                'structured_data' => '<script type="application/ld+json">
                                            {
                                                "@context": "https://schema.org",
                                                "@type": "Article",
                                                "headline": "",
                                                "image": "",
                                                "author": {
                                                    "@type": "",
                                                    "name": ""
                                                },
                                                "publisher": {
                                                    "@type": "Organization",
                                                    "name": "",
                                                    "logo": {
                                                        "@type": "ImageObject",
                                                        "url": ""
                                                    }
                                                },
                                                "datePublished": ""
                                            }
                                     </script>',
                "blog_id" => 3,
                "image" => null,
                // "service_id" => null,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => 'foundational-experts-a-must',
                "keyword" => "test blog 4 Keyword",
                "description" => "test blog 4 of description",
                "page" => metaPageEnum::Blog->value,

                'canonical_url' => 'https://restumping.test/',
                'structured_data' => '<script type="application/ld+json">
                                            {
                                                "@context": "https://schema.org",
                                                "@type": "Article",
                                                "headline": "",
                                                "image": "",
                                                "author": {
                                                    "@type": "",
                                                    "name": ""
                                                },
                                                "publisher": {
                                                    "@type": "Organization",
                                                    "name": "",
                                                    "logo": {
                                                        "@type": "ImageObject",
                                                        "url": ""
                                                    }
                                                },
                                                "datePublished": ""
                                            }
                                     </script>',
                "blog_id" => 4,
                "image" => null,
                // "service_id" => null,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => 'signs-that-your-house-needs-foundation_work',
                "keyword" => "test blog 5 Keyword",
                "description" => "test blog 5 of description",
                "page" => metaPageEnum::Blog->value,

                'canonical_url' => 'https://restumping.test/',
                'structured_data' => '<script type="application/ld+json">
                                            {
                                                "@context": "https://schema.org",
                                                "@type": "Article",
                                                "headline": "",
                                                "image": "",
                                                "author": {
                                                    "@type": "",
                                                    "name": ""
                                                },
                                                "publisher": {
                                                    "@type": "Organization",
                                                    "name": "",
                                                    "logo": {
                                                        "@type": "ImageObject",
                                                        "url": ""
                                                    }
                                                },
                                                "datePublished": ""
                                            }
                                     </script>',
                "blog_id" => 5,
                "image" => null,
                // "service_id" => null,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => 'what-is-underpinning',
                "keyword" => "test blog 6 Keyword",
                "description" => "test blog 6 of description",
                "page" => metaPageEnum::Blog->value,

                'canonical_url' => 'https://restumping.test/',
                'structured_data' => '<script type="application/ld+json">
                                            {
                                                "@context": "https://schema.org",
                                                "@type": "Article",
                                                "headline": "",
                                                "image": "",
                                                "author": {
                                                    "@type": "",
                                                    "name": ""
                                                },
                                                "publisher": {
                                                    "@type": "Organization",
                                                    "name": "",
                                                    "logo": {
                                                        "@type": "ImageObject",
                                                        "url": ""
                                                    }
                                                },
                                                "datePublished": ""
                                            }
                                     </script>',
                "blog_id" => 6,
                "image" => null,
                // "service_id" => null,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => 'what-is-restumping',
                "keyword" => "test blog 7 Keyword",
                "description" => "test blog 6 of description",
                "page" => metaPageEnum::Blog->value,

                'canonical_url' => 'https://restumping.test/',
                'structured_data' => '<script type="application/ld+json">
                                            {
                                                "@context": "https://schema.org",
                                                "@type": "Article",
                                                "headline": "",
                                                "image": "",
                                                "author": {
                                                    "@type": "",
                                                    "name": ""
                                                },
                                                "publisher": {
                                                    "@type": "Organization",
                                                    "name": "",
                                                    "logo": {
                                                        "@type": "ImageObject",
                                                        "url": ""
                                                    }
                                                },
                                                "datePublished": ""
                                            }
                                     </script>',
                "blog_id" => 7,
                "image" => null,
                // "service_id" => null,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => 'does-my-home-need-re-levelling',
                "keyword" => "test blog 8 Keyword",
                "description" => "test blog 8 of description",
                "page" => metaPageEnum::Blog->value,

                'canonical_url' => 'https://restumping.test/',
                'structured_data' => '<script type="application/ld+json">
                                            {
                                                "@context": "https://schema.org",
                                                "@type": "Article",
                                                "headline": "",
                                                "image": "",
                                                "author": {
                                                    "@type": "",
                                                    "name": ""
                                                },
                                                "publisher": {
                                                    "@type": "Organization",
                                                    "name": "",
                                                    "logo": {
                                                        "@type": "ImageObject",
                                                        "url": ""
                                                    }
                                                },
                                                "datePublished": ""
                                            }
                                     </script>',
                "blog_id" => 8,
                "image" => null,
                // "service_id" => null,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => "Gallery",
                "keyword" => "test Gallery Keyword",
                "description" => "test Gallery of description",
                "page" => metaPageEnum::Gallery->value,

                "canonical_url" => null,
                "structured_data" =>null,
                "blog_id" => null,
                "image" => null,
                // "service_id" => null,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => "About",
                "keyword" => "test About Keyword",
                "description" => "test About of description",
                "page" => metaPageEnum::About->value,

                'canonical_url' => 'https://restumping.test/',
                "structured_data" => '<script type="application/ld+json">
                                            {
                                                  "@context": "https://schema.org",
                                                  "@type": "WebSite",
                                                  "url": "https://yourwebsite.com",
                                                  "name": "Your Website Name",
                                                  "description": "Brief description of your website.",
                                                   "author": {
                                                        "@type": "Organization",
                                                        "name": "",

                                            }


                                </script>',
                "blog_id" => null,
                "image" => null,
                // "service_id" => null,
                "created_at" => now(),
                "updated_at" => now()
            ],
            [
                'title' => "Contact Us",
                "keyword" => "test contact Keyword",
                "description" => "test Contact of description",
                "page" => metaPageEnum::contact->value,

                "canonical_url" => null,
                "structured_data" =>null,
                "blog_id" => null,
                "image" => null,
                // "service_id" => null,
                "created_at" => now(),
                "updated_at" => now()
            ],
        ]);



            Blog::whereId(1)->update([
                "slug_url" => 'looking-to-buy-a-house-what-you-need-consider-first',
            ]);
             Blog::whereId(2)->update(
            [
                "slug_url" => 'quality-homes-need-quality-stumps',
            ]);
             Blog::whereId(3)->update(
            [
                "slug_url" => 'levelling-a-home-when-is-it-required',
            ]);

             Blog::whereId(4)->update(
            [
                "slug_url" => 'foundational-experts-a-must',
            ]);
            Blog::whereId(5)->update(
            [
                "slug_url" => 'signs-that-your-house-needs-foundation_work',
            ]);
            Blog::whereId(6)->update(
            [
                "slug_url" => 'what-is-underpinning',
            ]);
            Blog::whereId(7)->update(
            [
                "slug_url" => 'what-is-restumping',
            ]);
             Blog::whereId(8)->update(
            [
                "slug_url" => 'does-my-home-need-re-levelling',
            ]);


    }
}
