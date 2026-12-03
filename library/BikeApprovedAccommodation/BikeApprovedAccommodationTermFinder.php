<?php

declare(strict_types=1);

namespace Visit\BikeApprovedAccommodation;

use Municipio\PostObject\PostObjectInterface;
use WP_Error;
use WP_Term;
use WpService\Contracts\GetTheTerms;

/**
 * Finds the term that certifies a post as a bike approved accommodation.
 */
class BikeApprovedAccommodationTermFinder
{
    private const TAXONOMY = 'other';

    private const SLUGS = [
        'bike-approved-accommodation',
        'bike-approved-acommodation', // common misspelling of "accommodation"
        'bike-approved-accomodation', // common misspelling of "accommodation"
        'bike-approved',
        'bike-friendly-accommodation',
        'bike-friendly-acommodation', // common misspelling of "accommodation"
        'bike-friendly-places',
        'bike-friendly-place',
        'bike-friendly-location',
    ];

    public function __construct(
        private GetTheTerms $wpService,
    ) {}

    /**
     * The first of the post's terms in the "other" taxonomy with a bike approved slug, if any.
     */
    public function find(PostObjectInterface $post): ?WP_Term
    {
        /** @var array<WP_Term>|false|WP_Error $terms The contract's docblock names WP_Term unqualified. */
        $terms = $this->wpService->getTheTerms($post->getId(), self::TAXONOMY);

        if (!is_array($terms)) {
            return null;
        }

        foreach ($terms as $term) {
            if ($this->isBikeApproved($term)) {
                return $term;
            }
        }

        return null;
    }

    private function isBikeApproved(WP_Term $term): bool
    {
        return in_array($term->slug, self::SLUGS, true);
    }
}
