<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $lfca = \App\Models\Certification::where('name', 'LFCA')->first();

        $questions = [
            // Linux Fundamentals
            [
                'domain' => 'Linux Fundamentals',
                'question' => 'Which command shows the current working directory?',
                'options' => ['ls', 'pwd', 'cd', 'dir'],
                'correct_answer' => 'pwd',
                'explanation' => 'pwd (print working directory) prints the full path of the current directory.',
            ],
            [
                'domain' => 'Linux Fundamentals',
                'question' => 'Which command lists files in a directory?',
                'options' => ['pwd', 'cd', 'ls', 'mv'],
                'correct_answer' => 'ls',
                'explanation' => 'ls lists the contents of a directory.',
            ],
            [
                'domain' => 'Linux Fundamentals',
                'question' => 'Which command is used to change directories?',
                'options' => ['ls', 'pwd', 'cd', 'rm'],
                'correct_answer' => 'cd',
                'explanation' => 'cd (change directory) navigates between directories.',
            ],
            [
                'domain' => 'Linux Fundamentals',
                'question' => 'What does the chmod command do?',
                'options' => [
                    'Changes file ownership',
                    'Changes file permissions',
                    'Changes file name',
                    'Copies a file',
                ],
                'correct_answer' => 'Changes file permissions',
                'explanation' => 'chmod modifies the access permissions of files and directories.',
            ],
            [
                'domain' => 'Linux Fundamentals',
                'question' => 'Which command displays the contents of a file?',
                'options' => ['echo', 'cat', 'touch', 'mkdir'],
                'correct_answer' => 'cat',
                'explanation' => 'cat concatenates and displays file contents.',
            ],
            // System Administration
            [
                'domain' => 'System Administration',
                'question' => 'Which command shows running processes?',
                'options' => ['ls', 'ps', 'top', 'Both ps and top'],
                'correct_answer' => 'Both ps and top',
                'explanation' => 'ps gives a snapshot of running processes; top provides a dynamic real-time view.',
            ],
            [
                'domain' => 'System Administration',
                'question' => 'Which file contains user account information in Linux?',
                'options' => ['/etc/passwd', '/etc/shadow', '/etc/group', '/etc/hosts'],
                'correct_answer' => '/etc/passwd',
                'explanation' => '/etc/passwd stores user account information including username, UID, and home directory.',
            ],
            [
                'domain' => 'System Administration',
                'question' => 'Which command is used to add a new user in Linux?',
                'options' => ['adduser', 'useradd', 'newuser', 'Both adduser and useradd'],
                'correct_answer' => 'Both adduser and useradd',
                'explanation' => 'Both adduser (friendlier wrapper) and useradd (lower-level) create new users.',
            ],
            // Networking
            [
                'domain' => 'Networking',
                'question' => 'Which command tests connectivity to a remote host?',
                'options' => ['curl', 'ping', 'traceroute', 'dig'],
                'correct_answer' => 'ping',
                'explanation' => 'ping sends ICMP echo requests to check if a host is reachable.',
            ],
            [
                'domain' => 'Networking',
                'question' => 'What port does SSH use by default?',
                'options' => ['21', '22', '23', '80'],
                'correct_answer' => '22',
                'explanation' => 'SSH (Secure Shell) listens on TCP port 22 by default.',
            ],
            // Security
            [
                'domain' => 'Security',
                'question' => 'Which command changes file ownership in Linux?',
                'options' => ['chmod', 'chown', 'chgrp', 'sudo'],
                'correct_answer' => 'chown',
                'explanation' => 'chown changes the owner (and optionally group) of a file or directory.',
            ],
            [
                'domain' => 'Security',
                'question' => 'What does SSH stand for?',
                'options' => [
                    'Secure Shell Host',
                    'Secure Shell',
                    'Simple Shell Handler',
                    'System Shell',
                ],
                'correct_answer' => 'Secure Shell',
                'explanation' => 'SSH stands for Secure Shell, a cryptographic network protocol for secure remote access.',
            ],
            // Cloud Computing
            [
                'domain' => 'Cloud Computing',
                'question' => 'What is IaaS?',
                'options' => [
                    'Internet as a Service',
                    'Infrastructure as a Service',
                    'Integration as a Service',
                    'Information as a Service',
                ],
                'correct_answer' => 'Infrastructure as a Service',
                'explanation' => 'IaaS provides virtualised computing resources over the internet.',
            ],
            // DevOps Fundamentals
            [
                'domain' => 'DevOps Fundamentals',
                'question' => 'What is the purpose of a Dockerfile?',
                'options' => [
                    'To document a project',
                    'To define a Docker container image',
                    'To connect to a database',
                    'To configure networking',
                ],
                'correct_answer' => 'To define a Docker container image',
                'explanation' => 'A Dockerfile is a script of instructions to build a Docker container image.',
            ],
            // Storage
            [
                'domain' => 'Storage',
                'question' => 'Which command displays disk usage in Linux?',
                'options' => ['df', 'du', 'ls -l', 'Both df and du'],
                'correct_answer' => 'Both df and du',
                'explanation' => 'df reports filesystem disk space usage; du reports file/directory disk usage.',
            ],
        ];

        foreach ($questions as $data) {
            $domain = \App\Models\Domain::where('name', $data['domain'])
                ->where('certification_id', $lfca->id)
                ->first();

            if (!$domain) {
                continue;
            }

            $question = \App\Models\Question::firstOrCreate(
                [
                    'certification_id' => $lfca->id,
                    'domain_id' => $domain->id,
                    'question' => $data['question'],
                ],
                [
                    'correct_answer' => $data['correct_answer'],
                    'explanation' => $data['explanation'],
                ]
            );

            if ($question->wasRecentlyCreated) {
                foreach ($data['options'] as $optionText) {
                    \App\Models\QuestionOption::create([
                        'question_id' => $question->id,
                        'option_text' => $optionText,
                    ]);
                }
            }
        }
    }
}
