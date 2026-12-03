<?php

declare(strict_types=1);

namespace Visit\BikeApprovedAccommodation;

use Municipio\PostObject\PostObjectInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestDox;
use PHPUnit\Framework\TestCase;
use WP_Error;
use WP_Term;
use WpService\Implementations\FakeWpService;

class BikeApprovedAccommodationTermFinderTest extends TestCase
{
    #[TestDox('looks up the terms of the post in the "other" taxonomy by the post id')]
    public function testLooksUpOtherTermsByPostId()
    {
        $wpService = new FakeWpService(['getTheTerms' => false]);

        (new BikeApprovedAccommodationTermFinder($wpService))->find($this->getPost(42));

        static::assertSame([[42, 'other']], $wpService->methodCalls['getTheTerms']);
    }

    #[TestDox('finds the first term with a bike approved slug among the terms of the post')]
    public function testFindsFirstBikeApprovedTerm()
    {
        $bikeApproved = $this->getTerm(2, 'bike-approved');
        $terms = [$this->getTerm(1, 'wifi'), $bikeApproved, $this->getTerm(3, 'bike-friendly-place')];

        $term = $this->createFinder($terms)->find($this->getPost(42));

        static::assertSame($bikeApproved, $term);
    }

    #[TestDox('recognises the bike approved slug "$slug"')]
    #[DataProvider('bikeApprovedSlugs')]
    public function testRecognisesBikeApprovedSlug(string $slug)
    {
        $term = $this->getTerm(1, $slug);

        static::assertSame($term, $this->createFinder([$term])->find($this->getPost(42)));
    }

    public static function bikeApprovedSlugs(): array
    {
        return [
            'bike-approved-accommodation' => ['bike-approved-accommodation'],
            'bike-approved-acommodation' => ['bike-approved-acommodation'],
            'bike-approved-accomodation' => ['bike-approved-accomodation'],
            'bike-approved' => ['bike-approved'],
            'bike-friendly-accommodation' => ['bike-friendly-accommodation'],
            'bike-friendly-acommodation' => ['bike-friendly-acommodation'],
            'bike-friendly-places' => ['bike-friendly-places'],
            'bike-friendly-place' => ['bike-friendly-place'],
            'bike-friendly-location' => ['bike-friendly-location'],
        ];
    }

    #[TestDox('finds no term when none of the terms of the post has a bike approved slug')]
    public function testFindsNoTermWithoutBikeApprovedSlug()
    {
        static::assertNull($this->createFinder([$this->getTerm(1, 'wifi'), $this->getTerm(2, 'bike-rental')])->find($this->getPost(42)));
    }

    #[TestDox('finds no term when the post has no terms')]
    public function testFindsNoTermWithoutTerms()
    {
        static::assertNull($this->createFinder(false)->find($this->getPost(42)));
    }

    #[TestDox('finds no term when the terms cannot be retrieved')]
    public function testFindsNoTermOnError()
    {
        static::assertNull($this->createFinder(new WP_Error())->find($this->getPost(42)));
    }

    private function createFinder(array|false|WP_Error $terms): BikeApprovedAccommodationTermFinder
    {
        return new BikeApprovedAccommodationTermFinder(new FakeWpService(['getTheTerms' => static fn() => $terms]));
    }

    private function getPost(int $id): PostObjectInterface
    {
        $post = $this->createStub(PostObjectInterface::class);
        $post->method('getId')->willReturn($id);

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
