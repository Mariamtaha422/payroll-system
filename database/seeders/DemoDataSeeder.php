<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {

            // Prevent duplicate demo data
            if (
                DB::table('branches')->exists() ||
                DB::table('departments')->exists() ||
                DB::table('job_titles')->exists() ||
                DB::table('employees')->exists() ||
                DB::table('salary_months')->exists() ||
                DB::table('emp_salaries')->exists()
            ) {
                throw new RuntimeException(
                    'Demo tables are not empty. Please check existing data first.'
                );
            }

            $now = now();

            // 1. Branches
            $branches = [
                [
                    'branchName' => 'Main Branch',
                    'address' => 'El Mahalla El Kubra, Gharbia',
                ],
                [
                    'branchName' => 'Tanta Branch',
                    'address' => 'El Geish Street, Tanta',
                ],
                [
                    'branchName' => 'Mansoura Branch',
                    'address' => 'El Gomhoria Street, Mansoura',
                ],
            ];

            $branchIDs = [];

            foreach ($branches as $branch) {
                $branchIDs[] = DB::table('branches')->insertGetId([
                    ...$branch,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // 2. Departments - each department belongs to a branch
            $departments = [
                0 => [
                    'Sales',
                    'Maintenance',
                    'Accounting',
                ],
                1 => [
                    'Sales',
                    'Maintenance',
                    'Customer Service',
                ],
                2 => [
                    'Sales',
                    'Maintenance',
                    'Human Resources',
                ],
            ];

            $departmentIDs = [];

            foreach ($departments as $branchIndex => $branchDepartments) {
                foreach ($branchDepartments as $department) {
                    $departmentIDs[$branchIndex][$department] =
                        DB::table('departments')->insertGetId([
                            'departmentName' => $department,
                            'branch_id' => $branchIDs[$branchIndex],
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                }
            }

            // 3. Job Titles - each job title belongs to a branch
            $jobTitles = [
                0 => [
                    'Branch Manager',
                    'Sales Representative',
                    'Maintenance Technician',
                    'Accountant',
                ],
                1 => [
                    'Branch Manager',
                    'Sales Representative',
                    'Maintenance Technician',
                    'Customer Service Representative',
                ],
                2 => [
                    'Branch Manager',
                    'Sales Representative',
                    'Maintenance Technician',
                    'HR Specialist',
                ],
            ];

            $jobTitleIDs = [];

            foreach ($jobTitles as $branchIndex => $branchJobTitles) {
                foreach ($branchJobTitles as $jobTitle) {
                    $jobTitleIDs[$branchIndex][$jobTitle] =
                        DB::table('job_titles')->insertGetId([
                            'jobName' => $jobTitle,
                            'branch_id' => $branchIDs[$branchIndex],
                            'created_at' => $now,
                            'updated_at' => $now,
                        ]);
                }
            }

            // 4. Employees
            $employees = [
                [
                    'name' => 'Ahmed Mohamed',
                    'phone' => '01000000001',
                    'email' => 'ahmed@example.com',
                    'branch' => 0,
                    'department' => 'Sales',
                    'job' => 'Branch Manager',
                    'salary' => 12000,
                ],
                [
                    'name' => 'Sara Ali',
                    'phone' => '01000000002',
                    'email' => 'sara@example.com',
                    'branch' => 0,
                    'department' => 'Sales',
                    'job' => 'Sales Representative',
                    'salary' => 7500,
                ],
                [
                    'name' => 'Omar Hassan',
                    'phone' => '01000000003',
                    'email' => 'omar@example.com',
                    'branch' => 0,
                    'department' => 'Maintenance',
                    'job' => 'Maintenance Technician',
                    'salary' => 8500,
                ],
                [
                    'name' => 'Mona Ibrahim',
                    'phone' => '01000000004',
                    'email' => 'mona@example.com',
                    'branch' => 0,
                    'department' => 'Accounting',
                    'job' => 'Accountant',
                    'salary' => 9000,
                ],
                [
                    'name' => 'Youssef Adel',
                    'phone' => '01000000005',
                    'email' => 'youssef@example.com',
                    'branch' => 1,
                    'department' => 'Sales',
                    'job' => 'Branch Manager',
                    'salary' => 11500,
                ],
                [
                    'name' => 'Nour Mahmoud',
                    'phone' => '01000000006',
                    'email' => 'nour@example.com',
                    'branch' => 1,
                    'department' => 'Sales',
                    'job' => 'Sales Representative',
                    'salary' => 7000,
                ],
                [
                    'name' => 'Khaled Samir',
                    'phone' => '01000000007',
                    'email' => 'khaled@example.com',
                    'branch' => 1,
                    'department' => 'Maintenance',
                    'job' => 'Maintenance Technician',
                    'salary' => 8200,
                ],
                [
                    'name' => 'Salma Tarek',
                    'phone' => '01000000008',
                    'email' => 'salma@example.com',
                    'branch' => 1,
                    'department' => 'Customer Service',
                    'job' => 'Customer Service Representative',
                    'salary' => 6800,
                ],
                [
                    'name' => 'Mostafa Hany',
                    'phone' => '01000000009',
                    'email' => 'mostafa@example.com',
                    'branch' => 2,
                    'department' => 'Sales',
                    'job' => 'Branch Manager',
                    'salary' => 11000,
                ],
                [
                    'name' => 'Reem Mohamed',
                    'phone' => '01000000010',
                    'email' => 'reem@example.com',
                    'branch' => 2,
                    'department' => 'Sales',
                    'job' => 'Sales Representative',
                    'salary' => 7200,
                ],
                [
                    'name' => 'Hassan Ali',
                    'phone' => '01000000011',
                    'email' => 'hassan@example.com',
                    'branch' => 2,
                    'department' => 'Maintenance',
                    'job' => 'Maintenance Technician',
                    'salary' => 8000,
                ],
                [
                    'name' => 'Farah Ahmed',
                    'phone' => '01000000012',
                    'email' => 'farah@example.com',
                    'branch' => 2,
                    'department' => 'Human Resources',
                    'job' => 'HR Specialist',
                    'salary' => 8500,
                ],
            ];

            $employeeIDs = [];

            foreach ($employees as $employee) {
                $branchIndex = $employee['branch'];

                $employeeIDs[] = DB::table('employees')->insertGetId([
                    'name' => $employee['name'],
                    'phone' => $employee['phone'],
                    'email' => $employee['email'],
                    'photo' => null,
                    'branch_id' => $branchIDs[$branchIndex],
                    'department_id' => $departmentIDs[$branchIndex][$employee['department']],
                    'job_title_id' => $jobTitleIDs[$branchIndex][$employee['job']],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            // 5. Salary Months
            $months = [
                [
                    'monthName' => 'Oct-2026',
                    'openned' => false,
                    'factor' => 0.95,
                ],
                [
                    'monthName' => 'Nov-2026',
                    'openned' => false,
                    'factor' => 1,
                ],
                [
                    'monthName' => 'Dec-2026',
                    'openned' => true,
                    'factor' => 1.05,
                ],
            ];

            $salaryMonths = [];

            foreach ($months as $month) {
                $salaryMonths[] = [
                    'id' => DB::table('salary_months')->insertGetId([
                        'monthName' => $month['monthName'],
                        'openned' => $month['openned'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]),
                    'factor' => $month['factor'],
                ];
            }

            // 6. Employee Salaries
            foreach ($employees as $index => $employee) {
                foreach ($salaryMonths as $month) {
                    DB::table('emp_salaries')->insert([
                        'empID' => $employeeIDs[$index],
                        'salaryMonthID' => $month['id'],
                        'salaryAmount' => round(
                            $employee['salary'] * $month['factor'],
                            2
                        ),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        });

        $this->command->info('Demo data inserted successfully!');
    }
}
