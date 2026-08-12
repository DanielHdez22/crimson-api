<?php

namespace App\Enums;

enum TmdbGenre: int
{
    case ACTION = 28;
    case ADVENTURE = 12;
    case ANIMATION = 16;
    case COMEDY = 35;
    case CRIME = 80;
    case DOCUMENTARY = 99;
    case DRAMA = 18;
    case FAMILY = 10751;
    case FANTASY = 14;
    case HISTORY = 36;
    case HORROR = 27;
    case MUSIC = 10402;
    case MYSTERY = 9648;
    case ROMANCE = 10749;
    case SCIENCE_FICTION = 878;
    case TV_MOVIE = 10770;
    case THRILLER = 53;
    case WAR = 10752;
    case WESTERN = 37;
    case ACTION_ADVENTURE = 10759;
    case KIDS = 10762;
    case NEWS = 10763;
    case REALITY = 10764;
    case SCI_FI_FANTASY = 10765;
    case SOAP = 10766;
    case TALK = 10767;
    case WAR_POLITICS = 10768;

    public function getName(): string
    {
        return match ($this) {
            self::ACTION           => 'Action',
            self::ADVENTURE        => 'Adventure',
            self::ANIMATION        => 'Animation',
            self::COMEDY           => 'Comedy',
            self::CRIME            => 'Crime',
            self::DOCUMENTARY      => 'Documentary',
            self::DRAMA            => 'Drama',
            self::FAMILY           => 'Family',
            self::FANTASY          => 'Fantasy',
            self::HISTORY          => 'History',
            self::HORROR           => 'Horror',
            self::MUSIC            => 'Music',
            self::MYSTERY          => 'Mystery',
            self::ROMANCE          => 'Romance',
            self::SCIENCE_FICTION  => 'Science Fiction',
            self::TV_MOVIE         => 'TV Movie',
            self::THRILLER         => 'Thriller',
            self::WAR              => 'War',
            self::WESTERN          => 'Western',
            self::ACTION_ADVENTURE => 'Action & Adventure',
            self::KIDS             => 'Kids',
            self::NEWS             => 'News',
            self::REALITY          => 'Reality',
            self::SCI_FI_FANTASY   => 'Sci-Fi & Fantasy',
            self::SOAP             => 'Soap',
            self::TALK             => 'Talk',
            self::WAR_POLITICS     => 'War & Politics',
        };
    }

    public static function getNameById(int $id): ?string
    {
        return self::tryFrom($id)?->getName();
    }
}
