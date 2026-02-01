<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\storeTaskRequest;
use App\Http\Requests\updateTaskRequest;
use App\Models\Task;
use Exception;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function getAllTasks(){
        $tasks = Task::all();
        return response()->json($tasks,200);
    }

 public function getTaskByPriority()
    {
          $tasks =Auth::user()->tasks()->orderByRaw("FIELD(priority,'high','medium','low')")->get();
        return response()->json($tasks,200);
    }

    public function index()
    {
          $tasks =Auth::user()->tasks;
        return response()->json($tasks,200);
    }


        /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
          $task = Task::find($id);
        return response()->json($task,200);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(storeTaskRequest $request)
    {

          $user_id= Auth::user()->id;
          $valData= $request->validated();
          $valData['user_id'] = $user_id;

        $task =Task::create($valData);
        return response()->json($task,201);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(updateTaskRequest $request, string $id)
    {

    $user_id= Auth::user()->id;
    $task = Task::find($id);
    if($task->user_id !=$user_id){
        return response()->json([
            'message' => 'unauthorized'
        ],403);
    }
        $valData= $request->validated();

        $task->update($valData);
        return response()->json($task,200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
$task = Task::find($id);
        $task->delete();
        }catch(Exception $e){

        return response()->json(
            [
                'error' => 'something went wrong ',
                'details'=> $e->getMessage()
            ],
            404
        );
        }


    }

        public function getUser($id){
        $user = Task::find($id)->user;
        return response()->json($user,200);
    }

////////////////////////////////////////////////////////////

  public function addCategoriesToTask(Request $request, $taskId){
        $task = Task::find($taskId);
        $task->categories()->attach($request->category_id);

        return response()->json('category attached successfully',200);
    }

    public function getTaskCategories($taskId){
        $categories = Task::find($taskId)->categories;
        return response()->json($categories,200);
    }


    public function addToFavorites($taskid){
        $task = Task::find($taskid);
        Auth::user()->favoriteTasks()->syncWithoutDetaching($taskid);
        return response()->json('task added to favorites successfully',200);
    }

    /*

    public function addToFavorites($taskId)
{
    $user = Auth::user();

    $task = Task::where('id', $taskId)
                ->where('user_id', $user->id)
                ->first();

    if (! $task) {
        return response()->json([
            'message' => 'Unauthorized or task not found'
        ], 403);
    }

    $user->favoriteTasks()->syncWithoutDetaching($taskId);

    return response()->json([
        'message' => 'Task added to favorites successfully'
    ], 200);


    }
*/

    public function removeFromFavorites($taskid){
        $task = Task::find($taskid);
        Auth::user()->favoriteTasks()->detach($taskid);
        return response()->json('task removed from favorites successfully',200);
    }

    public function getFavoriteTasks(){
        $tasks = Auth::user()->favoriteTasks;
        return response()->json($tasks,200);
    }




}
