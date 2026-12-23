
<?php
// ========================================
// DATA STRUCTURES - ATTENDANCE MANAGEMENT
// Member 1: Data Structures
// ========================================

// 1. ARRAY: Store student attendance records
function ds_store_records($records) {
    $students = [];

    foreach ($records as $record) {
        $students[] = $record;
    }

    return $students;
}

// 2. LINEAR SEARCH: Search student using USN
function ds_search_student($students, $usn) {
    foreach ($students as $student) {
        if (
            isset($student['usn']) &&
            strtolower($student['usn']) === strtolower($usn)
        ) {
            return $student;
        }
    }

    return null;
}

// 3. BUBBLE SORT: Sort students by attendance percentage
function ds_bubble_sort($students) {
    $n = count($students);

    for ($i = 0; $i < $n - 1; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {

            $first = $students[$j]['percentage'] ?? 0;
            $second = $students[$j + 1]['percentage'] ?? 0;

            if ($first < $second) {
                $temp = $students[$j];
                $students[$j] = $students[$j + 1];
                $students[$j + 1] = $temp;
            }
        }
    }

    return $students;
}

// 4. ATTENDANCE PERCENTAGE CALCULATION
function ds_attendance_percentage($present, $total) {
    if ($total <= 0) {
        return 0;
    }

    return round(($present / $total) * 100, 2);
}

// 5. ASSOCIATIVE ARRAY: Create student attendance record
function ds_create_record($usn, $name, $present, $total) {
    return [
        'usn' => $usn,
        'name' => $name,
        'present' => $present,
        'total' => $total,
        'percentage' => ds_attendance_percentage(
            $present,
            $total
        )
    ];
}
