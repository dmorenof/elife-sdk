<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\Articles\ById\Versions\ByVersion\Get\AllOfArticlePoaResponse;

enum AllOfArticlePoaResponseTypeEnum: string
{
    case Correction = 'correction';
    case Editorial = 'editorial';
    case ExpressionConcern = 'expression-concern';
    case Feature = 'feature';
    case Insight = 'insight';
    case RegisteredReport = 'registered-report';
    case ReplicationStudy = 'replication-study';
    case ResearchAdvance = 'research-advance';
    case ResearchArticle = 'research-article';
    case ResearchCommunication = 'research-communication';
    case Retraction = 'retraction';
    case ReviewArticle = 'review-article';
    case ScientificCorrespondence = 'scientific-correspondence';
    case ShortReport = 'short-report';
    case ToolsResources = 'tools-resources';
}
