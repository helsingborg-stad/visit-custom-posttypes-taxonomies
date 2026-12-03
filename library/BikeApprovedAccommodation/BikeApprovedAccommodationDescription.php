<?php

declare(strict_types=1);

namespace Visit\BikeApprovedAccommodation;

use AcfService\Contracts\GetField;
use Municipio\PostObject\PostObjectInterface;
use WP_Term;
use WpService\Contracts\TermDescription;

/**
 * The description of a bike approved accommodation term, written for a specific place.
 */
class BikeApprovedAccommodationDescription
{
    private const PLACE_NAME_PLACEHOLDERS = ['[plats]', '[place]'];

    public function __construct(
        private GetField $acfService,
        private TermDescription $wpService,
    ) {}

    /**
     * The term's description field, or its plain description when the field has no value,
     * with the place name placeholders replaced by the title of the place.
     */
    public function get(WP_Term $term, PostObjectInterface $place): string
    {
        return str_replace(self::PLACE_NAME_PLACEHOLDERS, $place->getTitle(), $this->getTermDescription($term));
    }

    private function getTermDescription(WP_Term $term): string
    {
        return $this->toText($this->acfService->getField('description', 'term_' . $term->term_id) ?? $this->wpService->termDescription($term->term_id));
    }

    private function toText(mixed $value): string
    {
        return is_string($value) ? $value : '';
    }
}
