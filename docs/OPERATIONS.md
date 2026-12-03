# eLife SDK for PHP: operations

48 operations. Each is a static method of a facade class (`ElifeSDK\...`); configure the SDK once with `ELifeSciencesAPISDK::configure()`, then call them. The same operations are available on a connection object: `Client::connect($configuration)->resource(Resources\...::class)`.

| Operation | HTTP | Path | Call |
| --- | --- | --- | --- |
| Get a list of annotations, sorted by date. | GET | `/annotations` | `Annotations::get()` |
| Get a list of annual reports, sorted by year. | GET | `/annual-reports` | `AnnualReports::get()` |
| Get an annual report. | GET | `/annual-reports/{year}` | `AnnualReports::getByYear()` |
| Get a list of articles, sorted by date. | GET | `/articles` | `Articles::get()` |
| Get an article. | GET | `/articles/{id}` | `Articles::getById()` |
| Get related articles. | GET | `/articles/{id}/related` | `Articles\ById\Related::get()` |
| Get an article history. | GET | `/articles/{id}/versions` | `Articles\ById\Versions::get()` |
| Get an article. | GET | `/articles/{id}/versions/{version}` | `Articles\ById\Versions::getByVersion()` |
| BioProtocol protocol data for a specific article | GET | `/bioprotocol/article/{id}` | `Bioprotocol\Article::getById()` |
| Get a list of articles, sorted by publication date. | GET | `/blog-articles` | `BlogArticles::get()` |
| Get an article. | GET | `/blog-articles/{id}` | `BlogArticles::getById()` |
| Get a list of collections, sorted by date. | GET | `/collections` | `Collections::get()` |
| Get a collection. | GET | `/collections/{id}` | `Collections::getById()` |
| Get a list of community-relevant content, sorted by date. | GET | `/community` | `Community::get()` |
| Get a list of covers. | GET | `/covers` | `Covers::get()` |
| Get a list of current covers. | GET | `/covers/current` | `Covers\Current::get()` |
| Get a list of digests, sorted by start date. | GET | `/digests` | `Digests::get()` |
| Get a digest. | GET | `/digests/{id}` | `Digests::getById()` |
| Upsert a digest. | PUT | `/digests/{id}` | `Digests::putById()` |
| Get a list of events, sorted by start date. | GET | `/events` | `Events::get()` |
| Get an event. | GET | `/events/{id}` | `Events::getById()` |
| Get highlights list. | GET | `/highlights/{list}` | `Highlights::getByListResource()` |
| Get a list of current highlights. | GET | `/highlights/{list}/current` | `Highlights\ByListResource\Current::get()` |
| Get a list of interviews, sorted by publication date. | GET | `/interviews` | `Interviews::get()` |
| Get an interview. | GET | `/interviews/{id}` | `Interviews::getById()` |
| Get a list of job adverts, sorted by publication date. | GET | `/job-adverts` | `JobAdverts::get()` |
| Get a job advert. | GET | `/job-adverts/{id}` | `JobAdverts::getById()` |
| Get a list of labs posts, sorted by publication date. | GET | `/labs-posts` | `LabsPosts::get()` |
| Get an post. | GET | `/labs-posts/{id}` | `LabsPosts::getById()` |
| Get citation metrics for a piece of content | GET | `/metrics/{type}/{id}/citations` | `Metrics\ByType\ById\Citations::get()` |
| Get citation metrics for an article version | GET | `/metrics/{type}/{id}/citations/version/{version}` | `Metrics\ByType\ById\Citations\Version::getByVersion()` |
| Get a metric for a piece of content | GET | `/metrics/{type}/{id}/{metric}` | `Metrics\ByType\ById::getByMetric()` |
| Get a list of people, sorted by surname then given name. | GET | `/people` | `People::get()` |
| Get a person. | GET | `/people/{id}` | `People::getById()` |
| Get a list of episodes, sorted by number. | GET | `/podcast-episodes` | `PodcastEpisodes::get()` |
| Get an episode. | GET | `/podcast-episodes/{number}` | `PodcastEpisodes::getByNumber()` |
| Get a list of press packages, sorted by publication date. | GET | `/press-packages` | `PressPackages::get()` |
| Get a press package. | GET | `/press-packages/{id}` | `PressPackages::getById()` |
| Get a list of profiles, sorted by surname then given name. | GET | `/profiles` | `Profiles::get()` |
| Get a profile. | GET | `/profiles/{id}` | `Profiles::getById()` |
| Get a list of promotional collections, sorted by date. | GET | `/promotional-collections` | `PromotionalCollections::get()` |
| Get a promotional collection. | GET | `/promotional-collections/{id}` | `PromotionalCollections::getById()` |
| Get a list of recommendations. | GET | `/recommendations/{type}/{id}` | `Recommendations\ByType::getById()` |
| Get a list of Reviewed preprints, sorted by date. | GET | `/reviewed-preprints` | `ReviewedPreprints::get()` |
| Get a reviewed preprint. | GET | `/reviewed-preprints/{id}` | `ReviewedPreprints::getById()` |
| Search. | GET | `/search` | `Search::get()` |
| Get a list of subjects, sorted by name. | GET | `/subjects` | `Subjects::get()` |
| Get a subject. | GET | `/subjects/{id}` | `Subjects::getById()` |
