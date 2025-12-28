<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
        // 1. Create Users
        $users = [
            [
                'username' => 'admin',
                'email' => 'admin@tatwa3.com',
                'password_hash' => password_hash('password', PASSWORD_DEFAULT),
                'role' => 'admin',
                'full_name' => 'Ahmed Admin',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'donor1',
                'email' => 'donor@tatwa3.com',
                'password_hash' => password_hash('password', PASSWORD_DEFAULT),
                'role' => 'donor',
                'full_name' => 'Khalid Donor',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'volunteer1',
                'email' => 'volunteer@tatwa3.com',
                'password_hash' => password_hash('password', PASSWORD_DEFAULT),
                'role' => 'volunteer',
                'full_name' => 'Sara Volunteer',
                'created_at' => date('Y-m-d H:i:s'),
            ]
        ];
        $this->db->table('users')->insertBatch($users);

        // 2. Create Campaigns
        $campaigns = [
            [
                'user_id' => 1,
                'title' => 'مياه نظيفة للقرى النائية',
                'slug' => 'clean-water-villages',
                'description' => 'المساعدة في توفير مياه الشرب النظيفة للأسر المحتاجة في المناطق النائية.',
                'image' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'goal_amount' => 20000.00,
                'current_amount' => 12500.00,
                'category' => 'إغاثة',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id' => 1,
                'title' => 'برنامج دعم التعليم',
                'slug' => 'education-support',
                'description' => 'توفير الكتب والزي المدرسي والمستلزمات للأطفال غير القادرين.',
                'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'goal_amount' => 15000.00,
                'current_amount' => 8300.00,
                'category' => 'تعليم',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'user_id' => 1,
                'title' => 'كفالة الأيتام',
                'slug' => 'orphan-sponsorship',
                'description' => 'رعاية شاملة للأيتام تشمل التعليم والصحة والمعيشة.',
                'image' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'goal_amount' => 50000.00,
                'current_amount' => 15400.00,
                'category' => 'رعاية',
                'status' => 'active',
                'created_at' => date('Y-m-d H:i:s'),
            ]
        ];
        $this->db->table('campaigns')->insertBatch($campaigns);

        // 3. Create Stories
        $stories = [
            [
                'title' => 'شباب متطوعون ينقذون قرية',
                'slug' => 'youth-save-village',
                'excerpt' => 'مجموعة من المتطوعين ساهموا في توفير مياه شرب نظيفة لقرية كاملة.',
                'content' => 'في إحدى القرى النائية التي كانت تعاني من شح المياه الصالحة للشرب...',
                'image' => 'https://images.unsplash.com/photo-1593113598332-cd288d649433?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'category' => 'إغاثة',
                'published_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'بسمة جديدة لطفل مريض',
                'slug' => 'new-smile-child',
                'excerpt' => 'بفضل تبرعاتكم، تمكنا من إجراء عملية جراحية ناجحة لطفل.',
                'content' => 'كان الطفل "أحمد" يعاني منذ ولادته من تشوه خلقي...',
                'image' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80',
                'category' => 'صحة',
                'published_at' => date('Y-m-d H:i:s'),
            ]
        ];
        $this->db->table('stories')->insertBatch($stories);
    }
}
