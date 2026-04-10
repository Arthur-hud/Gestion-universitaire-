<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Exercise;
use App\Models\Formation;
use App\Models\Mark;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with Malian data.
     */
    public function run(): void
    {
        // ── 1. Create Formations (Mali Specific) ──
        $formationsData = [
            ['name' => 'Licence Génie Logiciel', 'description' => 'Développement web, mobile et ingénierie logicielle.', 'duration_hours' => 600, 'price' => 250000],
            ['name' => 'Licence Réseaux et Télécoms', 'description' => 'Infrastructures réseaux, sécurité et télécommunications.', 'duration_hours' => 650, 'price' => 250000],
            ['name' => 'Master Intelligence Artificielle', 'description' => 'Machine learning, data science et big data.', 'duration_hours' => 400, 'price' => 450000],
            ['name' => 'Licence Économie et Gestion', 'description' => 'Management, finance et économie d\'entreprise.', 'duration_hours' => 500, 'price' => 200000],
            ['name' => 'Médecine Générale', 'description' => 'Faculté de médecine et d\'odontostomatologie (FMOS).', 'duration_hours' => 1200, 'price' => 500000],
        ];

        $formations = collect();
        foreach ($formationsData as $f) {
            $formations->push(Formation::create($f));
        }

        // ── 2. Create Users ──
        // Admin
        User::create([
            'name'     => 'Ousmane Diarra (Admin)',
            'email'    => 'admin@studyspace.ml',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Teachers (Malian Names)
        $teacherNames = [
            'Prof. Mamadou Kéita', 'Dr. Aminata Touré', 'Prof. Cheick Oumar Bagayoko', 'Dr. Fatoumata Diallo', 
            'Prof. Ibrahim Sidibé', 'Dr. Mariam Coulibaly', 'Prof. Seydou Traoré', 'Dr. Oumou Sangaré'
        ];
        
        $teachers = collect();
        foreach ($teacherNames as $i => $name) {
            $teachers->push(User::create([
                'name' => $name,
                'email' => 'prof' . ($i+1) . '@studyspace.ml',
                'password' => Hash::make('password'),
                'role' => 'teacher',
            ]));
        }

        // Students (Malian Names)
        $studentNames = [
            'Awa Sanogo', 'Moussa Cissé', 'Bintou Diakité', 'Alioune Kanté', 'Kadidia Dembélé',
            'Issa Maïga', 'Ousmane Sylla', 'Aïssata Camara', 'Bakary Konaté', 'Salif Keïta',
            'Safiétou N\'Diaye', 'Amadou Bamba', 'Fanta Diop', 'Youssouf Fofana', 'Kadiatou Samaké'
        ];

        $students = collect();
        foreach ($studentNames as $i => $name) {
            $students->push(User::create([
                'name' => $name,
                'email' => 'etudiant' . ($i+1) . '@studyspace.ml',
                'password' => Hash::make('password'),
                'role' => 'student',
            ]));
        }

        // ── 3. Create Courses ──
        $coursesData = [
            ['name' => 'Algorithmique & Structures de Données', 'code' => 'INF101'],
            ['name' => 'Programmation Web PHP/Laravel', 'code' => 'INF205'],
            ['name' => 'Administration Systèmes Linux', 'code' => 'RES102'],
            ['name' => 'Droit des Affaires', 'code' => 'ECO304'],
            ['name' => 'Anatomie Humaine', 'code' => 'MED101'],
            ['name' => 'Mathématiques Discrètes', 'code' => 'MAT101'],
            ['name' => 'Bases de Données Avancées', 'code' => 'BDD202'],
        ];

        $courses = collect();
        foreach ($coursesData as $c) {
            $courses->push(Course::create([
                'formation_id' => $formations->random()->id,
                'teacher_id' => $teachers->random()->id,
                'name' => $c['name'],
                'code' => $c['code'],
                'description' => 'Cours magistral et travaux dirigés.',
                'credits' => rand(3, 6),
            ]));
        }

        // ── 4. Create Exercises ──
        $exercises = collect();
        foreach ($courses as $course) {
            for ($i = 1; $i <= 3; $i++) {
                $exercises->push(Exercise::create([
                    'course_id' => $course->id,
                    'title' => 'Devoir n°' . $i . ' - ' . $course->name,
                    'description' => 'À rendre sur la plateforme avant la date limite.',
                    'max_score' => 20.00,
                    'due_date' => now()->addDays(rand(5, 30)),
                ]));
            }
        }

        // ── 5. Create Marks ──
        foreach ($exercises as $exercise) {
            // Assign marks to 5-10 random students for each exercise
            $randomStudents = $students->random(rand(5, 10));
            
            foreach ($randomStudents as $student) {
                Mark::create([
                    'exercise_id' => $exercise->id,
                    'student_id' => $student->id,
                    'score' => rand(8, 20), // Notes entre 8 et 20 sur 20
                    'comments' => rand(0, 1) ? 'Bon travail.' : 'Peut mieux faire.',
                ]);
            }
        }
    }
}
