<?php

namespace Database\Seeders;

use App\Models\WorkoutSchedule;
use Illuminate\Database\Seeder;

class WorkoutScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $schedules = [
            [
                'day_of_week'         => 'Monday',
                'workout_name'        => 'Chest & Triceps Power',
                'workout_description' => 'Bench Press 4x10, Incline Dumbbell Press 3x12, Cable Crossovers 3x15, Skullcrushers 4x12, Tricep Rope Pushdowns 3x15.',
                'duration'            => '1 Hour',
                'time_slot'           => '07:00 AM - 08:00 AM',
                'trainer_name'        => 'John Carter',
                'sort_order'          => 1,
            ],
            [
                'day_of_week'         => 'Tuesday',
                'workout_name'        => 'Back & Biceps Hypertrophy',
                'workout_description' => 'Lat Pulldowns 4x12, Barbell Bent-Over Rows 4x10, Seated Cable Rows 3x12, Bicep Barbell Curls 4x12, Hammer Curls 3x15.',
                'duration'            => '1 Hour',
                'time_slot'           => '07:00 AM - 08:00 AM',
                'trainer_name'        => 'Mike Johnson',
                'sort_order'          => 2,
            ],
            [
                'day_of_week'         => 'Wednesday',
                'workout_name'        => 'Leg Day & Core Strength',
                'workout_description' => 'Barbell Squats 4x10, Romanian Deadlifts 4x12, Leg Press 3x15, Standing Calf Raises 4x20, Hanging Leg Raises 3x15.',
                'duration'            => '1 Hour',
                'time_slot'           => '07:00 AM - 08:00 AM',
                'trainer_name'        => 'John Carter',
                'sort_order'          => 3,
            ],
            [
                'day_of_week'         => 'Thursday',
                'workout_name'        => 'Shoulders & Abs Blast',
                'workout_description' => 'Overhead Military Press 4x10, Dumbbell Lateral Raises 4x15, Reverse Pec Deck Flyes 3x15, Cable Woodchoppers 3x15.',
                'duration'            => '1 Hour',
                'time_slot'           => '07:00 AM - 08:00 AM',
                'trainer_name'        => 'Emily Davis',
                'sort_order'          => 4,
            ],
            [
                'day_of_week'         => 'Friday',
                'workout_name'        => 'Cardio HIIT & Conditioning',
                'workout_description' => 'Treadmill Sprints 15 mins, Battle Ropes 4x45 secs, Kettlebell Swings 4x20, Rowing Machine 10 mins, Plank Hold 3x60 secs.',
                'duration'            => '1 Hour',
                'time_slot'           => '07:00 AM - 08:00 AM',
                'trainer_name'        => 'Emily Davis',
                'sort_order'          => 5,
            ],
            [
                'day_of_week'         => 'Saturday',
                'workout_name'        => 'Full Body Functional Fit',
                'workout_description' => 'Deadlifts 4x8, Clean & Press 3x10, Box Jumps 4x12, Pull-Ups 3xMax, Farmers Walk 3x50m.',
                'duration'            => '1 Hour',
                'time_slot'           => '08:00 AM - 09:00 AM',
                'trainer_name'        => 'Mike Johnson',
                'sort_order'          => 6,
            ],
            [
                'day_of_week'         => 'Sunday',
                'workout_name'        => 'Active Recovery & Yoga Mobility',
                'workout_description' => 'Guided Foam Rolling, Dynamic Hamstring & Hip Openers, 30-min Gentle Yoga Flow, Meditation & Sauna Recovery.',
                'duration'            => '1 Hour',
                'time_slot'           => '09:00 AM - 10:00 AM',
                'trainer_name'        => 'Sarah Williams',
                'sort_order'          => 7,
            ],
        ];

        foreach ($schedules as $sched) {
            WorkoutSchedule::updateOrCreate(['day_of_week' => $sched['day_of_week']], $sched);
        }
    }
}
