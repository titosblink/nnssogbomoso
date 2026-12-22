<?php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class BroadsheetExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected array $rows;
    protected array $subjects;
    protected string $className;
    protected string $session;
    protected string $term;

    public function __construct(array $rows, array $subjects, string $className, string $session, string $term)
    {
        $this->rows      = $rows;
        $this->subjects  = $subjects;
        $this->className = $className;
        $this->session   = $session;
        $this->term      = $term;
    }

    public function collection(): Collection
    {
        $data = [];
        foreach ($this->rows as $i => $student) {
            $row = [
                'rank'    => $i + 1,
                'name'    => $student->surname . ' ' . $student->othername,
                'studentid' => $student->studentid,
            ];
            foreach ($this->subjects as $subj) {
                $row[$subj] = $student->$subj ?? 0;
            }
            $row['total']   = $student->total_score ?? 0;
            $row['average'] = round($student->average_score ?? 0, 1);
            $data[] = $row;
        }
        return collect($data);
    }

    public function headings(): array
    {
        $heads = ['#', 'Name', 'Student ID'];
        foreach ($this->subjects as $subj) {
            $heads[] = $subj;
        }
        $heads[] = 'Total';
        $heads[] = 'Average';
        return $heads;
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1e3a5f']], 'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true]],
        ];
    }
}
