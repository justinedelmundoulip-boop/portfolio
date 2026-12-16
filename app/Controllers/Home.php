<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $data = [
            'title' => 'Justine & Emmanuel | Portfolio',

            'members' => [
                [
                    'name' => 'Justine Ulip',
                    'age' => 21,
                    'initials' => 'JU',
                    'facebook' => 'https://www.facebook.com/justine.delmundo.275185',
                    'role' => 'Information Systems Student',
                    'bio' => 'A dedicated Information Systems student with a strong interest in technical writing, technical documentation, and developing clear, user-friendly instructional content. Committed to translating complex technical concepts into accessible information through effective communication, structured documentation, and continuous learning.',

                    'interests' => [
                        'Exploring new technologies and digital tools',
                        'Learning basic programming and web development',
                        'Watching AI stories'
                    ],

                    'skills' => [
                        'HTML',
                        'CSS',
                        'JavaScript',
                        'PHP',
                        'OOP'
                    ],

                    'goals' => [
                        'Systems Analyst',
                        'IS Project Manager'
                    ],
                    'certificate' =>[
                        'NCII for CSS'
                    ]
                ],

                [
                    'name' => 'Emmanuel Garcia',
                    'age' => 20,
                    'initials' => 'EG',
                    'facebook' => 'https://www.facebook.com/emmanuelzk.garcia',
                    'role' => 'Information Systems Student',
                    'bio' => 'A dedicated Information Systems student with a strong interest in web development, game development, user interface design, and creating innovative digital solutions. Passionate about exploring emerging technologies, developing interactive applications, and designing engaging, user-friendly experiences while continuously enhancing technical and creative skills.',

                    'interests' => [
                        'Developing problem-solving and analytical skills',
                        'Troubleshooting computer and software issues',
                        'Gaming'
                    ],

                    'skills' => [
                        'HTML',
                        'CSS',
                        'JavaScript',
                        'PHP'
                    ],

                    'goals' => [
                        'Software Developer',
                        'Information Systems Specialist'
                    ]
                ]
            ],

            'project' => [
                'name' => 'Student Information Management System',

                'description' => 'An ongoing capstone project focused on developing a web-based system designed to streamline student information management and improve administrative processes. The system aims to provide an organized platform for managing student records, accessing important information, and enhancing data accessibility and efficiency.',

                'status' => 'Ongoing'
            ]
        ];

        return view('portfolio/index', $data);
    }
}
