<?php

declare(strict_types=1);

namespace Visit\BikeApprovedAccommodation;

use AcfService\Implementations\FakeAcfService;
use Municipio\PostObject\PostObjectInterface;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use WP_Term;
use WpService\Implementations\FakeWpService;

class BikeApprovedAccommodationInfoTest extends TestCase
{
    #[TestDox('renders the bike approved accommodation partial with the description and filters it as content')]
    public function testRendersPartialWithDescriptionAsContent()
    {
        $rendered = [];
        $wpService = $this->createWpService([$this->getTerm(7, 'bike-approved')]);
        $info = new BikeApprovedAccommodationInfo(
            new BikeApprovedAccommodationTermFinder($wpService),
            new BikeApprovedAccommodationDescription(new FakeAcfService(['getField' => '<p>[place] is bike friendly</p>']), $wpService),
            static function (string $view, array $data) use (&$rendered): string {
                $rendered = [$view, $data];
                return '<div>info</div>';
            },
            $wpService,
        );

        static::assertSame('<div>filtered info</div>', $info->render($this->getPost()));
        static::assertSame(['partials.bike-approved-accommodation', ['description' => '<p>Hotel Kärnan is bike friendly</p>']], $rendered);
        static::assertSame([['the_content', '<div>info</div>']], $wpService->methodCalls['applyFilters']);
    }

    #[TestDox('renders nothing when the place is not a bike approved accommodation')]
    public function testRendersNothingWhenNotBikeApproved()
    {
        $wpService = $this->createWpService([$this->getTerm(7, 'wifi')]);
        $info = new BikeApprovedAccommodationInfo(
            new BikeApprovedAccommodationTermFinder($wpService),
            new BikeApprovedAccommodationDescription(new FakeAcfService(['getField' => '<p>Bikes welcome</p>']), $wpService),
            static fn(): string => static::fail('The partial must not be rendered'),
            $wpService,
        );

        static::assertSame('', $info->render($this->getPost()));
        static::assertArrayNotHasKey('applyFilters', $wpService->methodCalls);
    }

    private function createWpService(array $terms): FakeWpService
    {
        return new FakeWpService([
            'getTheTerms' => $terms,
            'applyFilters' => static fn(string $_hookName, string $value): string => str_replace('info', 'filtered info', $value),
        ]);
    }

    private function getPost(): PostObjectInterface
    {
        $post = $this->createStub(PostObjectInterface::class);
        $post->method('getId')->willReturn(42);
        $post->method('getTitle')->willReturn('Hotel Kärnan');

        return $post;
    }

    private function getTerm(int $id, string $slug): WP_Term
    {
        $term = new WP_Term((object) []);
        $term->term_id = $id;
        $term->slug = $slug;

        return $term;
    }
}
