<?php
namespace App\Services;


use App\Models\Task;
use Carbon\Carbon;


class DashboardService
{


    public function getStatistics($userId)
    {


        $tasks = Task::where(
            'user_id',
            $userId
        );


        return [

            /*
            Résumé général
            */

            'total_tasks' =>

                $tasks->count(),

            /*
            Statuts
            */

            'status' =>

                [
                    'todo' =>

                        Task::where('user_id', $userId)
                            ->where('status', 'todo')
                            ->count(),


                    'in_progress' =>

                        Task::where('user_id', $userId)
                            ->where('status', 'in_progress')
                            ->count(),



                    'completed' =>

                        Task::where('user_id', $userId)
                            ->where('status', 'completed')
                            ->count(),

                ],



            /*
            Priorités
            */


            'priority' => [


                'high' =>

                    Task::where('user_id', $userId)
                        ->where('priority', 'high')
                        ->count(),


                'medium' =>

                    Task::where('user_id', $userId)
                        ->where('priority', 'medium')
                        ->count(),


                'low' =>

                    Task::where('user_id', $userId)
                        ->where('priority', 'low')
                        ->count(),

            ],


            /*
            Productivité
            */


            'productivity' => [


                'completed_today' =>

                    Task::where('user_id', $userId)
                        ->whereDate(
                            'completed_at',
                            today()
                        )
                        ->count(),



                'completed_this_month' =>

                    Task::where('user_id', $userId)
                        ->whereMonth(
                            'completed_at',
                            now()->month
                        )
                        ->count(),


            ],



            /*
            Temps moyen
            */


            'average_completion_time' =>

                $this->averageCompletionTime($userId)



        ];


    }




    private function averageCompletionTime($userId)
    {


        $tasks = Task::where(
            'user_id',
            $userId
        )
            ->whereNotNull(
                'completed_at'
            )
            ->whereNotNull(
                'started_at'
            )
            ->get();


        if ($tasks->count() == 0) {
            return 0;
        }



        $total = 0;


        foreach ($tasks as $task) {


            $total += Carbon::parse(
                $task->started_at
            )
                ->diffInMinutes(
                    $task->completed_at
                );


        }



        return round(
            $total / $tasks->count()
        );


    }


}