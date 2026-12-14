<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Encapsulates the portfolio project collection.
 * Replace findAll() with a database query when a projects table is introduced.
 */
class ProjectModel extends Model
{
    protected array $projects = [
        [
            'number' => '01',
            'title' => 'Harbor House',
            'type' => 'Community platform',
            'description' => 'A calmer way for neighborhood organizations to publish events, resources, and stories.',
            'tags' => ['UX strategy', 'CodeIgniter 4', 'Responsive UI'],
            'color' => 'coral',
            'featured' => true,
        ],
        [
            'number' => '02',
            'title' => 'Study Sprint',
            'type' => 'Learning companion',
            'description' => 'A lightweight study planner that turns big assignments into clear, achievable sessions.',
            'tags' => ['Product design', 'PHP', 'Accessibility'],
            'color' => 'mint',
            'featured' => true,
        ],
        [
            'number' => '03',
            'title' => 'Local Table',
            'type' => 'Food directory',
            'description' => 'A warm, searchable directory helping people discover independent food makers in Calapan.',
            'tags' => ['Research', 'Visual design', 'Content'],
            'color' => 'lavender',
            'featured' => false,
        ],
        [
            'number' => '04',
            'title' => 'Open Ledger',
            'type' => 'Civic dashboard',
            'description' => 'An approachable data experience for understanding public projects and shared resources.',
            'tags' => ['Data storytelling', 'Dashboard', 'HTML/CSS'],
            'color' => 'gold',
            'featured' => false,
        ],
    ];

    public function findAll(): array
    {
        return $this->projects;
    }

    public function featured(): array
    {
        return array_values(array_filter($this->projects, static fn (array $project): bool => $project['featured']));
    }
}
