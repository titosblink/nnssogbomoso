<?php
namespace App\Imports;

use App\Models\Students;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;

class StudentsImport implements ToModel, WithHeadingRow, SkipsEmptyRows
{
    public function model(array $row)
    {
        $studentId = trim($row['studentid'] ?? '');
        $surname   = trim($row['studentname'] ?? '');

        if ($studentId === '' || $surname === '') {
            return null;
        }

        // Skip if student ID already exists
        if (Students::where('studentid', $studentId)->exists()) {
            return null;
        }

        return new Students([
            'studentid'      => $studentId,
            'surname'        => $surname,
            'othername'      => trim($row['othername']      ?? ''),
            'gender'         => trim($row['gender']         ?? ''),
            'parent'         => trim($row['parentstat']     ?? ''),
            'clas'           => trim($row['class']          ?? ''),
            'house'          => trim($row['house']          ?? ''),
            'division'       => trim($row['division']       ?? ''),
            'dob'            => trim($row['dob']            ?? '') ?: null,
            'states'         => trim($row['states']         ?? ''),
            'lga'            => trim($row['lga']            ?? ''),
            'place_of_birth' => trim($row['place_of_birth'] ?? ''),
            'parent_address' => trim($row['parent_address'] ?? ''),
            'parent_phone'   => trim($row['parent_phone']   ?? ''),
        ]);
    }
}
