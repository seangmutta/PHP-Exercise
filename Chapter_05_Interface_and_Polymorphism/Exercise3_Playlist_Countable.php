<?php

// Create Playlist Class
class Playlist implements Countable, IteratorAggregate
{
    private array $songs = [];

    // Add Song
    public function add(string $song): void
    {
        $this->songs[] = $song;
    }

    // Count Songs
    public function count(): int
    {
        return count($this->songs);
    }

    // Get Iterator
    public function getIterator(): Iterator
    {
        return new ArrayIterator($this->songs);
    }
}

// Create Object
$playlist = new Playlist();

// Add Songs
$playlist->add("Song A");
$playlist->add("Song B");
$playlist->add("Song C");

// Count Songs
echo "Total Songs: " . count($playlist);

echo "<br>";

// Display Songs
foreach ($playlist as $index => $song) {
    echo ($index + 1) . ". " . $song . "<br>";
}

//Total Songs: 3

//1. Song A
//2. Song B
//3. Song C
?>