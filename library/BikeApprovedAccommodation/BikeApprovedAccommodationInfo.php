<?php

declare(strict_types=1);

namespace Visit\BikeApprovedAccommodation;

use Closure;
use Municipio\PostObject\PostObjectInterface;
use WpService\Contracts\ApplyFilters;

/**
 * Renders the bike approved accommodation info of a place.
 */
class BikeApprovedAccommodationInfo
{
    private const VIEW = 'partials.bike-approved-accommodation';

    /**
     * @param Closure(string, array<string, string>): string $renderView
     */
    public function __construct(
        private BikeApprovedAccommodationTermFinder $termFinder,
        private BikeApprovedAccommodationDescription $description,
        private Closure $renderView,
        private ApplyFilters $wpService,
    ) {}

    /**
     * The info as filtered content, or an empty string when the place is not a bike approved accommodation.
     */
    public function render(PostObjectInterface $place): string
    {
        $term = $this->termFinder->find($place);

        if ($term === null) {
            return '';
        }

        $html = ($this->renderView)(self::VIEW, ['description' => $this->description->get($term, $place)]);

        return (string) $this->wpService->applyFilters('the_content', $html);
    }
}
