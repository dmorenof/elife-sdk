<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Interviews\ById\Get\AllOfResponse;

final class AllOfResponseIntervieweeResponse extends \Dmorenof\SdkRuntime\DTO
{
    public \ElifeSDK\Collections\Interviews\ById\Get\AllOfResponse\Interviewee\IntervieweeCvCollection $cv;
}
