<?php

declare(strict_types=1);

namespace Visit\BikeApprovedAccommodation;

use AcfService\Implementations\FakeAcfService;
use Municipio\PostObject\PostObjectInterface;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use WP_Term;
use WpService\Implementations\FakeWpService;

class AppendBikeApprovedAccommodationInfoToContentTest extends TestCase
{
    #[TestDox('appends the bike approved accommodation info to the content of places')]
    public function testAppendsInfoToContentOfPlaces()
    {
        static::assertSame('<p>Content</p><div>info</div>', $this->createFilter()->filterContent('<p>Content</p>', $this->getPost('place')));
    }

    #[TestDox('leaves the content of other post types untouched')]
    public function testLeavesContentOfOtherPostTypesUntouched()
    {
        static::assertSame('<p>Content</p>', $this->createFilter()->filterContent('<p>Content</p>', $this->getPost('page')));
    }

    private function createFilter(): AppendBikeApprovedAccommodationInfoToContent
    {
        $term = new WP_Term((object) []);
        $term->term_id = 7;
        $term->slug = 'bike-approved';

        $wpService = new FakeWpService([
            'getTheTerms' => [$term],
            'applyFilters' => static fn(string $_hookName, string $value): string => $value,
        ]);

        return new AppendBikeApprovedAccommodationInfoToContent(new BikeApprovedAccommodationInfo(
            new BikeApprovedAccommodationTermFinder($wpService),
            new BikeApprovedAccommodationDescription(new FakeAcfService(['getField' => 'Bikes welcome']), $wpService),
            static fn(): string => '<div>info</div>',
            $wpService,
        ));
    }

    private function getPost(string $postType): PostObjectInterface
    {
        $post = $this->createStub(PostObjectInterface::class);
        $post->method('getId')->willReturn(42);
        $post->method('getPostType')->willReturn($postType);

        return $post;
    }
}
