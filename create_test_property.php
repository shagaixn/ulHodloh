<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Property;

// Create test property
$property = new Property();
$property->title = 'Төвд байрлах орон сууц';
$property->slug = 'tuvd-bairlah-oron-suuts';
$property->description = 'Маш тав тухтай 3 өрөө орон сууц. Бүх зүйлтэй, шинэ засвар хийлгэсэн.';
$property->price = 450000000;
$property->beds = 3;
$property->baths = 2;
$property->area = 85;
$property->property_type = 'Орон сууц';
$property->status = 'for_sale';
$property->approved = true;
$property->city = 'Улаанбаатар';
$property->country = 'Монгол';
$property->address = 'Сүхбаатар дүүрэг, 1-р хороо';
$property->user_id = 1;
$property->save();

echo "✓ Зар амжилттай нэмэгдлээ! ID: {$property->id}\n";

// Create another property
$property2 = new Property();
$property2->title = 'Хан-Уул дахь байшин';
$property2->slug = 'han-uul-dahi-baishin';
$property2->description = '2 давхар том байшин, гараж болон цэцэрлэгтэй.';
$property2->price = 650000000;
$property2->beds = 4;
$property2->baths = 3;
$property2->area = 250;
$property2->property_type = 'Байшин';
$property2->status = 'for_sale';
$property2->approved = true;
$property2->city = 'Улаанбаатар';
$property2->country = 'Монгол';
$property2->address = 'Хан-Уул дүүрэг';
$property2->user_id = 1;
$property2->save();

echo "✓ Зар амжилттай нэмэгдлээ! ID: {$property2->id}\n";

// Create one more
$property3 = new Property();
$property3->title = 'Түрээслэх оффис';
$property3->slug = 'tureesleh-offis';
$property3->description = 'Төвд байрлах оффис орон зай, сарын түрээс.';
$property3->price = 5000000;
$property3->beds = 0;
$property3->baths = 1;
$property3->area = 120;
$property3->property_type = 'Оффис';
$property3->status = 'for_rent';
$property3->approved = true;
$property3->city = 'Улаанбаатар';
$property3->country = 'Монгол';
$property3->address = 'Чингэлтэй дүүрэг, Сүхбаатар талбай';
$property3->user_id = 1;
$property3->save();

echo "✓ Зар амжилттай нэмэгдлээ! ID: {$property3->id}\n";

echo "\n🎉 Нийт 3 зар амжилттай үүсгэгдлээ!\n";
