<?php

declare(strict_types=1);

namespace ElifeSDK\DTOs;

/**
 * Content types
 */
final class ContentTypes2 extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'blogArticle',
        'collection',
        'correction',
        'editorial',
        'expressionConcern',
        'feature',
        'insight',
        'interview',
        'labsPost',
        'podcastEpisode',
        'registeredReport',
        'replicationStudy',
        'researchAdvance',
        'researchArticle',
        'researchCommunication',
        'retraction',
        'reviewArticle',
        'reviewedPreprint',
        'scientificCorrespondence',
        'shortReport',
        'toolsResources',
    ];

    protected const array PROPERTY_MAP = [
        'blog-article' => 'blogArticle',
        'expression-concern' => 'expressionConcern',
        'labs-post' => 'labsPost',
        'podcast-episode' => 'podcastEpisode',
        'registered-report' => 'registeredReport',
        'replication-study' => 'replicationStudy',
        'research-advance' => 'researchAdvance',
        'research-article' => 'researchArticle',
        'research-communication' => 'researchCommunication',
        'review-article' => 'reviewArticle',
        'reviewed-preprint' => 'reviewedPreprint',
        'scientific-correspondence' => 'scientificCorrespondence',
        'short-report' => 'shortReport',
        'tools-resources' => 'toolsResources',
    ];
    protected const array WIRE_PROPERTY_MAP = [
        'blogArticle' => 'blog-article',
        'expressionConcern' => 'expression-concern',
        'labsPost' => 'labs-post',
        'podcastEpisode' => 'podcast-episode',
        'registeredReport' => 'registered-report',
        'replicationStudy' => 'replication-study',
        'researchAdvance' => 'research-advance',
        'researchArticle' => 'research-article',
        'researchCommunication' => 'research-communication',
        'reviewArticle' => 'review-article',
        'reviewedPreprint' => 'reviewed-preprint',
        'scientificCorrespondence' => 'scientific-correspondence',
        'shortReport' => 'short-report',
        'toolsResources' => 'tools-resources',
    ];

    protected const array VALIDATION = [
        'blogArticle' => [
            'minimum' => 0,
        ],
        'collection' => [
            'minimum' => 0,
        ],
        'correction' => [
            'minimum' => 0,
        ],
        'editorial' => [
            'minimum' => 0,
        ],
        'expressionConcern' => [
            'minimum' => 0,
        ],
        'feature' => [
            'minimum' => 0,
        ],
        'insight' => [
            'minimum' => 0,
        ],
        'interview' => [
            'minimum' => 0,
        ],
        'labsPost' => [
            'minimum' => 0,
        ],
        'podcastEpisode' => [
            'minimum' => 0,
        ],
        'registeredReport' => [
            'minimum' => 0,
        ],
        'replicationStudy' => [
            'minimum' => 0,
        ],
        'researchAdvance' => [
            'minimum' => 0,
        ],
        'researchArticle' => [
            'minimum' => 0,
        ],
        'researchCommunication' => [
            'minimum' => 0,
        ],
        'retraction' => [
            'minimum' => 0,
        ],
        'reviewArticle' => [
            'minimum' => 0,
        ],
        'reviewedPreprint' => [
            'minimum' => 0,
        ],
        'scientificCorrespondence' => [
            'minimum' => 0,
        ],
        'shortReport' => [
            'minimum' => 0,
        ],
        'toolsResources' => [
            'minimum' => 0,
        ],
    ];

    /**
     * Number of blog articles in the result set
     */
    public int $blogArticle {
        set {
            $this->assigning('blogArticle', $value);
            $this->blogArticle = $value;
        }
    }
    /**
     * Number of collections in the result set
     */
    public int $collection {
        set {
            $this->assigning('collection', $value);
            $this->collection = $value;
        }
    }
    /**
     * Number of correction articles in the result set
     */
    public int $correction {
        set {
            $this->assigning('correction', $value);
            $this->correction = $value;
        }
    }
    /**
     * Number of editorial articles in the result set
     */
    public int $editorial {
        set {
            $this->assigning('editorial', $value);
            $this->editorial = $value;
        }
    }
    /**
     * Number of expression of concern articles in the result set
     */
    public int $expressionConcern {
        set {
            $this->assigning('expressionConcern', $value);
            $this->expressionConcern = $value;
        }
    }
    /**
     * Number of feature articles in the result set
     */
    public int $feature {
        set {
            $this->assigning('feature', $value);
            $this->feature = $value;
        }
    }
    /**
     * Number of insight articles in the result set
     */
    public int $insight {
        set {
            $this->assigning('insight', $value);
            $this->insight = $value;
        }
    }
    /**
     * Number of interviews in the result set
     */
    public int $interview {
        set {
            $this->assigning('interview', $value);
            $this->interview = $value;
        }
    }
    /**
     * Number of Labs posts in the result set
     */
    public int $labsPost {
        set {
            $this->assigning('labsPost', $value);
            $this->labsPost = $value;
        }
    }
    /**
     * Number of podcast episodes in the result set
     */
    public int $podcastEpisode {
        set {
            $this->assigning('podcastEpisode', $value);
            $this->podcastEpisode = $value;
        }
    }
    /**
     * Number of registered reports in the result set
     */
    public int $registeredReport {
        set {
            $this->assigning('registeredReport', $value);
            $this->registeredReport = $value;
        }
    }
    /**
     * Number of replication studies in the result set
     */
    public int $replicationStudy {
        set {
            $this->assigning('replicationStudy', $value);
            $this->replicationStudy = $value;
        }
    }
    /**
     * Number of research advances in the result set
     */
    public int $researchAdvance {
        set {
            $this->assigning('researchAdvance', $value);
            $this->researchAdvance = $value;
        }
    }
    /**
     * Number of research articles in the result set
     */
    public int $researchArticle {
        set {
            $this->assigning('researchArticle', $value);
            $this->researchArticle = $value;
        }
    }
    /**
     * Number of research communication articles in the result set
     */
    public int $researchCommunication {
        set {
            $this->assigning('researchCommunication', $value);
            $this->researchCommunication = $value;
        }
    }
    /**
     * Number of retraction articles in the result set
     */
    public int $retraction {
        set {
            $this->assigning('retraction', $value);
            $this->retraction = $value;
        }
    }
    /**
     * Number of review articles in the result set
     */
    public int $reviewArticle {
        set {
            $this->assigning('reviewArticle', $value);
            $this->reviewArticle = $value;
        }
    }
    /**
     * Number of reviewed-preprints in the result set
     */
    public int $reviewedPreprint {
        set {
            $this->assigning('reviewedPreprint', $value);
            $this->reviewedPreprint = $value;
        }
    }
    /**
     * Number of scientific correspondence articles in the result set
     */
    public int $scientificCorrespondence {
        set {
            $this->assigning('scientificCorrespondence', $value);
            $this->scientificCorrespondence = $value;
        }
    }
    /**
     * Number of short reports in the result set
     */
    public int $shortReport {
        set {
            $this->assigning('shortReport', $value);
            $this->shortReport = $value;
        }
    }
    /**
     * Number of tools and resources articles in the result set
     */
    public int $toolsResources {
        set {
            $this->assigning('toolsResources', $value);
            $this->toolsResources = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'blog-article' => is_int($value) ? $this->blogArticle = $value : parent::assignMember($name, $value),
            'collection' => is_int($value) ? $this->collection = $value : parent::assignMember($name, $value),
            'correction' => is_int($value) ? $this->correction = $value : parent::assignMember($name, $value),
            'editorial' => is_int($value) ? $this->editorial = $value : parent::assignMember($name, $value),
            'expression-concern' => is_int($value) ? $this->expressionConcern = $value : parent::assignMember($name, $value),
            'feature' => is_int($value) ? $this->feature = $value : parent::assignMember($name, $value),
            'insight' => is_int($value) ? $this->insight = $value : parent::assignMember($name, $value),
            'interview' => is_int($value) ? $this->interview = $value : parent::assignMember($name, $value),
            'labs-post' => is_int($value) ? $this->labsPost = $value : parent::assignMember($name, $value),
            'podcast-episode' => is_int($value) ? $this->podcastEpisode = $value : parent::assignMember($name, $value),
            'registered-report' => is_int($value) ? $this->registeredReport = $value : parent::assignMember($name, $value),
            'replication-study' => is_int($value) ? $this->replicationStudy = $value : parent::assignMember($name, $value),
            'research-advance' => is_int($value) ? $this->researchAdvance = $value : parent::assignMember($name, $value),
            'research-article' => is_int($value) ? $this->researchArticle = $value : parent::assignMember($name, $value),
            'research-communication' => is_int($value) ? $this->researchCommunication = $value : parent::assignMember($name, $value),
            'retraction' => is_int($value) ? $this->retraction = $value : parent::assignMember($name, $value),
            'review-article' => is_int($value) ? $this->reviewArticle = $value : parent::assignMember($name, $value),
            'reviewed-preprint' => is_int($value) ? $this->reviewedPreprint = $value : parent::assignMember($name, $value),
            'scientific-correspondence' => is_int($value) ? $this->scientificCorrespondence = $value : parent::assignMember($name, $value),
            'short-report' => is_int($value) ? $this->shortReport = $value : parent::assignMember($name, $value),
            'tools-resources' => is_int($value) ? $this->toolsResources = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
