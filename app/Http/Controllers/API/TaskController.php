<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Task;

class TaskController extends Controller
{
    public function index(Request $request){
        try{

            $query = auth()->user()->tasks();
            if($request->status){
                $query->where('status',$request->status);
            }

            if ($request->date) {
                $query->whereDate('due_date', $request->date);
            }
            $tasks = $query->paginate(10);

            return response()->json([
                'success' => true,
                'tasks' => $tasks
            ],200);

        }catch(\Exception $e){
            Log::error('Index Task Error' . $e->getMessage());
            return response()->json([
                'success' => false,
                'errors' => 'Server Error'
            ],500);
        }
    }

    public function create(Request $request){
        $request->validate([
                'title' => 'required',
                'description' => 'required',
                'status' => 'in:pending,in-progress,completed',
                'due_date' => 'required|date'
            ]);
        try{
            $task = new Task();
            $task->title = $request->title;
            $task->description = $request->description;
            $task->status = $request->status;
            $task->due_date = $request->due_date;
            auth()->user()->tasks()->save($task);

            return response()->json([
                'success' => true,
                'message' => 'Task Created Successfully',
                'task' => $task
            ],201);

        }catch(\Exception $e){
            Log::error('Create Task Error', [
                'user_id' => auth()->id(),
                'data' => $request->all(),
                'error' => $e->getMessage()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Server Error'
            ],500);
        }
    }

    public function view(Request $request, $id){

        try{
            $task = auth()->user()->tasks()->find($id);

             if (!$task) {
                return response()->json(['message' => 'Task not found'], 404);
            }
            return response()->json([
                'success' => true,
                'task' => $task
            ],200);

        }catch(\Exception $e){
            Log::error('View Task Error', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Server Error'
            ],500);
        }
    }

    public function update(Request $request, $id){

            $task = auth()->user()->tasks()->find($id);
             if (!$task) {
                return response()->json(['message' => 'Task not found'], 404);
            }

             $request->validate([
                'title' => 'required|max:255',
                'description' => 'required',
                'status' => 'in:pending,in-progress,completed',
                'due_date' => 'required|date'
            ]);

        try{
            

            $task->title = $request->title;
            $task->description = $request->description;
            $task->status = $request->status;
            $task->due_date = $request->due_date;
            $task->save();


            return response()->json([
                'success' => true,
                'message' => "Task Updated Successfully",
                'task' => $task
            ],200);

        }catch(\Exception $e){
            Log::error('Update Task Error', [
                'user_id' => auth()->id(),
                'data' => $request->all(),
                'error' => $e->getMessage()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Server Error'
            ],500);
        }
    }


    public function delete($id){

        try{
            $task = auth()->user()->tasks()->find($id);

            if (!$task) {
                return response()->json(['message' => 'Task not found'], 404);
            }

            $task->delete();
            return response()->json([
            'success' => true,
            'message' => 'Task Deleted Successfully'
            ],201);
        }catch(\Exception $e){
            Log::error('Delete Task Error', [
                'user_id' => auth()->id(),
                'error' => $e->getMessage()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Server Error'
            ],500);
        }
    }
}
