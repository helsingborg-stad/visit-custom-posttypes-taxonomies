<?php

declare(strict_types=1);

namespace Visit\BikeApprovedAccommodation;

use AcfService\Implementations\FakeAcfService;
use LogicException;
use Municipio\PostObject\PostObjectInterface;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\MockObject\Stub;
use PHPUnit\Framework\TestCase;
use WP_Term;
use WpService\Implementations\FakeWpService;

class BikeApprovedAccommodationDescriptionTest extends TestCase
{
    #[TestDox('uses the description field of the term')]
    public function testUsesDescriptionFieldOfTerm()
    {
        $acfService = new FakeAcfService(['getField' => '<p>Bikes welcome</p>']);
        $description = new BikeApprovedAccommodationDescription($acfService, new FakeWpService());

        static::assertSame('<p>Bikes welcome</p>', $description->get($this->getTerm(7), $this->getPost('Hotel')));
        static::assertSame([['description', 'term_7']], $acfService->methodCalls['getField']);
    }

    #[TestDox('falls back to the term description when the term has no description field value')]
    public function testFallsBackToTermDescription()
    {
        $wpService = new FakeWpService(['termDescription' => '<p>Term description</p>']);
        $description = new BikeApprovedAccommodationDescription(new FakeAcfService(['getField' => static fn() => null]), $wpService);

        static::assertSame('<p>Term description</p>', $description->get($this->getTerm(7), $this->getPost('Hotel')));
        static::assertSame([[7]], $wpService->methodCalls['termDescription']);
    }

    #[TestDox('does not fall back to the term description when the description field is empty')]
    public function testDoesNotFallBackWhenDescriptionFieldIsEmpty()
    {
        $wpService = new FakeWpService(['termDescription' => '<p>Term description</p>']);
        $description = new BikeApprovedAccommodationDescription(new FakeAcfService(['getField' => '']), $wpService);

        static::assertSame('', $description->get($this->getTerm(7), $this->getPost('Hotel')));
        static::assertArrayNotHasKey('termDescription', $wpService->methodCalls);
    }

    #[TestDox('is empty when the description field has no text')]
    public function testIsEmptyWhenDescriptionFieldHasNoText()
    {
        $description = new BikeApprovedAccommodationDescription(new FakeAcfService(['getField' => false]), new FakeWpService());

        static::assertSame('', $description->get($this->getTerm(7), $this->getPost('Hotel')));
    }

    #[TestDox('replaces the [plats] and [place] placeholders with the title of the place')]
    public function testReplacesPlaceholdersWithTitleOfPlace()
    {
        $description = new BikeApprovedAccommodationDescription(
            new FakeAcfService(['getField' => '<p>[plats] är cykelvänligt. [place] is bike friendly.</p>']),
            new FakeWpService(),
        );

        static::assertSame(
            '<p>Hotel Kärnan är cykelvänligt. Hotel Kärnan is bike friendly.</p>',
            $description->get($this->getTerm(7), $this->getPost('Hotel Kärnan')),
        );
    }

    #[TestDox('does not read the content of the place, so it is safe to use while the content is filtered')]
    public function testDoesNotReadContentOfPlace()
    {
        $post = $this->getPost('Hotel');
        $post->method('getContent')->willThrowException(new LogicException('getContent() must not be called'));

        $description = new BikeApprovedAccommodationDescription(new FakeAcfService(['getField' => '[place]']), new FakeWpService());

        static::assertSame('Hotel', $description->get($this->getTerm(7), $post));
    }

    private function getPost(string $title): PostObjectInterface&Stub
    {
        $post = $this->createStub(PostObjectInterface::class);
        $post->method('getTitle')->willReturn($title);

        return $post;
    }

    private function getTerm(int $id): WP_Term
    {
        $term = new WP_Term((object) []);
        $term->term_id = $id;

        return $term;
    }
}
