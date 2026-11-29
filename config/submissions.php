<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Draft Submissions
    |--------------------------------------------------------------------------
    */

    'drafts' => [

        'research-proposal-draft' => [
            'title' => 'Research Proposal',
            'deadline_title' => 'Research Proposal',
            'type' => 'DOCUMENT',
            'evaluator' => 'SUPERVISOR',
            'allowed_extensions' => ['pdf', 'doc', 'docx'],
        ],

        'literature-review-draft' => [
            'title' => 'Literature Review',
            'deadline_title' => 'Complete Literature Review',
            'type' => 'DOCUMENT',
            'evaluator' => 'SUPERVISOR',
            'allowed_extensions' => ['pdf', 'doc', 'docx'],
        ],

        'progress-report-1-draft' => [
            'title' => 'Progress Report 1',
            'deadline_title' => 'Progress Report 1',
            'type' => 'DOCUMENT',
            'evaluator' => 'SUPERVISOR',
            'allowed_extensions' => ['pdf', 'doc', 'docx'],
        ],

        'methodology-and-design-draft' => [
            'title' => 'Methodology and Design',
            'deadline_title' => 'Methodology and Design',
            'type' => 'DOCUMENT',
            'evaluator' => 'SUPERVISOR',
            'allowed_extensions' => ['pdf', 'doc', 'docx'],
        ],

        'data-collection-draft' => [
            'title' => 'Data Collection',
            'deadline_title' => 'Data Collection',
            'type' => 'DOCUMENT',
            'evaluator' => 'SUPERVISOR',
            'allowed_extensions' => ['pdf', 'doc', 'docx'],
        ],

        'progress-report-2-draft' => [
            'title' => 'Progress Report 2',
            'deadline_title' => 'Progress Report 2',
            'type' => 'DOCUMENT',
            'evaluator' => 'SUPERVISOR',
            'allowed_extensions' => ['pdf', 'doc', 'docx'],
        ],

        'final-dissertation-draft' => [
            'title' => 'Final Dissertation',
            'deadline_title' => 'Final Dissertation',
            'type' => 'DOCUMENT',
            'evaluator' => 'SUPERVISOR',
            'allowed_extensions' => ['pdf', 'doc', 'docx'],
        ],

        /*
        |--------------------------------------------------------------------------
        | Presentation Drafts
        |--------------------------------------------------------------------------
        */

        'proposal-presentation-draft' => [
            'title' => 'Proposal Presentation',
            'deadline_title' => 'Proposal Presentation',
            'type' => 'DOCUMENT',
            'evaluator' => 'SUPERVISOR',
            'allowed_extensions' => ['ppt', 'pptx'],
        ],

        'interim-presentation-draft' => [
            'title' => 'Interim Presentation',
            'deadline_title' => 'Interim Presentation',
            'type' => 'DOCUMENT',
            'evaluator' => 'SUPERVISOR',
            'allowed_extensions' => ['ppt', 'pptx'],
        ],

        'final-presentation-draft' => [
            'title' => 'Final Presentation',
            'deadline_title' => 'Final Presentation',
            'type' => 'DOCUMENT',
            'evaluator' => 'SUPERVISOR',
            'allowed_extensions' => ['ppt', 'pptx'],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Final Submissions
    |--------------------------------------------------------------------------
    */

    'finals' => [

        'research-proposal' => [
            'title' => 'Research Proposal',
            'deadline_title' => 'Research Proposal',
            'type' => 'DOCUMENT',
            'evaluator' => 'SUPERVISOR',
            'allowed_extensions' => ['pdf', 'doc', 'docx'],
        ],

        'progress-report-1' => [
            'title' => 'Progress Report 1',
            'deadline_title' => 'Progress Report 1',
            'type' => 'DOCUMENT',
            'evaluator' => 'SUPERVISOR',
            'allowed_extensions' => ['pdf', 'doc', 'docx'],
        ],

        'progress-report-2' => [
            'title' => 'Progress Report 2',
            'deadline_title' => 'Progress Report 2',
            'type' => 'DOCUMENT',
            'evaluator' => 'SUPERVISOR',
            'allowed_extensions' => ['pdf', 'doc', 'docx'],
        ],

        'final-dissertation' => [
            'title' => 'Final Dissertation',
            'deadline_title' => 'Final Dissertation',
            'type' => 'DOCUMENT',
            'evaluator' => 'SUPERVISOR',
            'allowed_extensions' => ['pdf', 'doc', 'docx'],
        ],

        /*
        |--------------------------------------------------------------------------
        | Final Presentations
        |--------------------------------------------------------------------------
        */

        'proposal-presentation' => [
            'title' => 'Proposal Presentation',
            'deadline_title' => 'Proposal Presentation',
            'type' => 'DOCUMENT',
            'evaluator' => 'PANEL',
            'allowed_extensions' => ['ppt', 'pptx'],
        ],

        'interim-presentation' => [
            'title' => 'Interim Presentation',
            'deadline_title' => 'Interim Presentation',
            'type' => 'DOCUMENT',
            'evaluator' => 'PANEL',
            'allowed_extensions' => ['ppt', 'pptx'],
        ],

        'final-presentation' => [
            'title' => 'Final Presentation',
            'deadline_title' => 'Final Presentation',
            'type' => 'DOCUMENT',
            'evaluator' => 'PANEL',
            'allowed_extensions' => ['ppt', 'pptx'],
        ],

    ],

];
