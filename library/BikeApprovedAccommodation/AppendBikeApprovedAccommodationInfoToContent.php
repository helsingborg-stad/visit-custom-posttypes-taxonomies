<?php

declare(strict_types=1);

namespace Visit\BikeApprovedAccommodation;

use Municipio\PostObject\PostObjectInterface;

/**
 * Appends the bike approved accommodation info to the content of places.
 */
class AppendBikeApprovedAccommodationInfoToContent
{
    private const POST_TYPE = 'place';

    public function __construct(
        private BikeApprovedAccommodationInfo $info,
    ) {}

    /**
     * Handler of the "Municipio/PostObject/getContent" filter.
     */
    public function filterContent(string $content, PostObjectInterface $post): string
    {
        if ($post->getPostType() !== self::POST_TYPE) {
            return $content;
        }

        return $content . $this->info->render($post);
    }
}
