<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder; use App\Models\Product;
class DatabaseSeeder extends Seeder { public function run():void {
 $items=[
 ['Wireless Headphones','سماعات لاسلكية','wireless-headphones','Comfortable wireless headphones with clear sound.','سماعات لاسلكية بصوت واضح ومريح.',39.99,25,'Electronics','https://images.unsplash.com/photo-1505740420928-5e560c06d30b?w=800'],
 ['Everyday Backpack','حقيبة يومية','everyday-backpack','A versatile backpack for work and travel.','حقيبة عملية للعمل والسفر.',29.50,18,'Accessories','https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=800'],
 ['Ceramic Coffee Set','طقم قهوة سيراميك','ceramic-coffee-set','Minimal ceramic cups for your home.','أكواب سيراميك بتصميم بسيط.',22.00,30,'Home','https://images.unsplash.com/photo-1514228742587-6b1558f0870d?w=800'],
 ['Smart Watch','ساعة ذكية','smart-watch','Track your daily activity and notifications.','تابع نشاطك اليومي وإشعاراتك.',59.00,12,'Electronics','https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=800'],
 ['Desk Lamp','مصباح مكتب','desk-lamp','Modern lighting for your workspace.','إضاءة عصرية لمساحة العمل.',18.75,20,'Home','https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=800'],
 ['Classic Sneakers','حذاء رياضي كلاسيكي','classic-sneakers','Comfortable everyday sneakers.','حذاء مريح للاستخدام اليومي.',45.00,15,'Fashion','https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800']
 ];
 foreach($items as $i){Product::updateOrCreate(['slug'=>$i[2]],['name'=>$i[0],'name_ar'=>$i[1],'slug'=>$i[2],'description'=>$i[3],'description_ar'=>$i[4],'price'=>$i[5],'stock'=>$i[6],'category'=>$i[7],'image'=>$i[8],'is_active'=>true]);}
}}
