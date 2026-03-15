<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Attendance;
use App\Models\StudentWallet;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Carbon;


class AttendanceController extends Controller
{
    // attendance system student
    public function saveAttendance(Request $request)
    {
       
        $request->validate([
            'teacher_id' => 'required|integer',
            'shift' => 'required',
            'students' => 'required|array',
            'students.*.student_id' => 'required|exists:students,id',
            'students.*.status' => 'required|in:present,absent',
        ]);

        $teacherId = $request->teacher_id;
        $today = Carbon::now()->toDateString();

        $presentCount = 0;
        $absentCount = 0;

        foreach ($request->students as $record) {
            $student = Student::find($record['student_id']);

            // if(!$stundent){
            //     return response()->json([
            //         'status' => False,
            //         'message' => 'Data not found',
            //     ]);
            // }

            $status = $record['status'];

            // Save attendance
            Attendance::create([
                'student_id' => $student->id,
                'date'       => $today,
                'status'     => $status,
                'school_id'  => $student->school_id,
                'teacher_id' => $teacherId,
                'shift'       => $request->shift,
                'role'        => 'student'
            ]);

            if ($status === 'absent') {
            
                $absentCount++;
            } else {
               $presentCount++;

                // Calculate per-day fee (assuming 22 working days)
                $perDayFee = $student->per_month_fee / 22;

                // Get wallet balance
                $credits = StudentWallet::where('student_id', $student->id)
                    ->where('ladger_status', 'credit')
                    ->sum('student_coins');

                $debits = StudentWallet::where('student_id', $student->id)
                    ->where('ladger_status', 'debit')
                    ->sum('student_coins');

                $balance = $credits - $debits;

                // Only deduct if enough balance exists
                if ($balance >= $perDayFee) {
                    StudentWallet::create([
                        'student_id'     => $student->id,
                        'ladger_status'  => 'debit',
                        'student_coins'  => $balance - $perDayFee,
                        'payment_date'   => $today,
                        'status'         => 'active',
                        'source' => 'attendance',
                    ]);
                }
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Attendance saved for ' . $today,
            'summary' => [
                'present' => $presentCount,
                'absent'  => $absentCount,
                'date'    => $today,
            ],
        ]);
    }


    // get attendance
    public function getAttendanceStudents($id){

      $children_ids = Student::where('user_id',$id)->first();

      if (!$children_ids) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found',
                'data'    => [],
            ], 404);
        }

        $totalDays =  Attendance::where('student_id', $id)->where('role','student')
            ->distinct('date')
            ->count('date');

        $absentDays = Attendance::where('student_id', $id)->where('role','student')
            ->where('status', 'absent')
            ->count();

        $presentDays = Attendance::where('student_id', $id)->where('role','student')
        ->where('status', 'present')
        ->count();

        $attendancePercentage = $totalDays > 0 
        ? round(($presentDays / $totalDays) * 100)
        : 0;

        return response()->json([
            'total_days' => $totalDays,
            'present_days' => $presentDays,
            'absent_days' => $absentDays,
            'percentage' => $attendancePercentage
        ]);
    }


    // get attendance
    public function getAttendanceTeacher($id){

      $children_ids = Teacher::where('user_id',$id)->first();

      if (!$children_ids) {
            return response()->json([
                'success' => false,
                'message' => 'Data not found',
                'data'    => [],
            ], 404);
        }

        $totalDays =  Attendance::where('teacher_id', $id)->where('role','teacher')
            ->distinct('date')
            ->count('date');

        $absentDays = Attendance::where('teacher_id', $id)->where('role','teacher')
            ->where('status', 'absent')
            ->count();

        $presentDays = Attendance::where('teacher_id', $id)->where('role','teacher')
        ->where('status', 'present')
        ->count();



        $attendancePercentage = $totalDays > 0 
        ? round(($presentDays / $totalDays) * 100)
        : 0;

        return response()->json([
            'total_days' => $totalDays,
            'present_days' => $presentDays,
            'absent_days' => $absentDays,
            'percentage' => $attendancePercentage
        ]);
    }

    // attendance system teacher
    public function teacherattendance(Request $request)
    {
       
        $request->validate([
            'coordinator_id' => 'required|integer',
            'shift' => 'required',
            'teachers' => 'required|array',
            'teachers.*.teacher_id' => 'required|exists:teachers,id',
            'teachers.*.status' => 'required|in:present,absent',
        ]);

        $coordinator_id = $request->coordinator_id;
        $today = Carbon::now()->toDateString();

        $presentCount = 0;
        $absentCount = 0;

        foreach ($request->teachers as $record) {
            $teacher = Teacher::find($record['teacher_id']);

            $status = $record['status'];

            // Save attendance
            Attendance::create([
                'date'       => $today,
                'status'     => $status,
                'school_id'  => $teacher->school_id,
                'teacher_id' => $teacher->id,
                'coordinator_id' => $coordinator_id,
                'shift'       => $request->shift,
                'role'        => 'teacher'
            ]);

            if ($status === 'absent') {
            
                $absentCount++;
            } else {
               $presentCount++;
                
            }
        }

        return response()->json([
            'status' => true,
            'message' => 'Attendance saved for ' . $today,
            'summary' => [
                'present' => $presentCount,
                'absent'  => $absentCount,
                'date'    => $today,
            ],
        ]);
    }

}
