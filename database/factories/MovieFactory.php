<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MovieFactory extends Factory
{
    private static array $movieData = [
        [
            'title' => 'The Shadow Protocol',
            'plot' => 'A CIA analyst discovers a secret program that predicts terrorist attacks. As she digs deeper, she realizes the predictions are causing the attacks. She must expose the conspiracy before becoming the next target.',
            'director' => 'Sarah Chen',
            'genres' => ['thriller', 'action', 'mystery'],
            'mood' => 'tense',
            'release_year' => 2023,
        ],
        [
            'title' => 'Moonlit Dreams',
            'plot' => 'A small-town baker falls for a mysterious stranger who only appears at night. When she discovers he is a time traveler from the future trying to prevent a disaster, they must choose between love and saving the world.',
            'director' => 'Emma Rodriguez',
            'genres' => ['romance', 'fantasy', 'drama'],
            'mood' => 'bittersweet',
            'release_year' => 2022,
        ],
        [
            'title' => 'Code Warriors',
            'plot' => 'A team of teenage hackers stumbles upon a corporate conspiracy to control the internet. Using their skills and wit, they launch a digital rebellion while staying one step ahead of the authorities.',
            'director' => 'Marcus Kim',
            'genres' => ['action', 'sci-fi', 'adventure'],
            'mood' => 'energetic',
            'release_year' => 2024,
        ],
        [
            'title' => 'The Last Garden',
            'plot' => 'In a future where plants are extinct, a botanist discovers a secret underground garden. She must protect it from corporations while teaching humanity to value nature again.',
            'director' => 'Amara Okonkwo',
            'genres' => ['sci-fi', 'drama', 'environmental'],
            'mood' => 'hopeful',
            'release_year' => 2023,
        ],
        [
            'title' => 'Echoes of Laughter',
            'plot' => 'A washed-up comedian gets one last chance at a comeback when he is hired to perform at a retirement home. Through his interactions with the elderly residents, he rediscovers his love for making people laugh and finds redemption.',
            'director' => 'Tom Brennan',
            'genres' => ['comedy', 'drama'],
            'mood' => 'uplifting',
            'release_year' => 2021,
        ],
        [
            'title' => 'Crimson Horizon',
            'plot' => 'After Earth becomes uninhabitable, the last ship of human survivors discovers a habitable planet. But the crew must decide whether to colonize it or honor the intelligent alien life already living there.',
            'director' => 'Yuki Tanaka',
            'genres' => ['sci-fi', 'thriller', 'philosophical'],
            'mood' => 'contemplative',
            'release_year' => 2024,
        ],
        [
            'title' => 'Kitchen Chaos',
            'plot' => 'An uptight food critic is forced to compete in a cooking reality show. Paired with a reckless street food chef, they clash, bond, and create culinary magic while falling for each other.',
            'director' => 'Lisa Martinez',
            'genres' => ['comedy', 'romance'],
            'mood' => 'lighthearted',
            'release_year' => 2022,
        ],
        [
            'title' => 'The Silent Witness',
            'plot' => 'A deaf forensic artist becomes the only witness to a murder. Unable to hear the killer but able to see every detail, she must recreate the crime scene through art while the killer hunts her down.',
            'director' => 'David Nguyen',
            'genres' => ['thriller', 'crime', 'mystery'],
            'mood' => 'suspenseful',
            'release_year' => 2023,
        ],
        [
            'title' => 'Beyond the Stars',
            'plot' => 'Two astronauts stranded on Mars form an unlikely friendship as they struggle to survive. When rescue seems impossible, they must make the ultimate sacrifice for each other.',
            'director' => 'Hassan Al-Rashid',
            'genres' => ['drama', 'sci-fi', 'survival'],
            'mood' => 'emotional',
            'release_year' => 2021,
        ],
        [
            'title' => 'Dance of Shadows',
            'plot' => 'A prima ballerina discovers her new dance partner is a former spy. Together they must perform the ballet of their lives while uncovering a plot to assassinate a world leader during the premiere.',
            'director' => 'Svetlana Petrov',
            'genres' => ['action', 'thriller', 'romance'],
            'mood' => 'intense',
            'release_year' => 2024,
        ],
        [
            'title' => 'The Memory Thief',
            'plot' => 'In a world where memories can be stolen and sold, a detective who lost his own memories must solve a series of memory heists. Each recovered memory brings him closer to the truth about his past.',
            'director' => 'Christopher Lee',
            'genres' => ['sci-fi', 'mystery', 'noir'],
            'mood' => 'dark',
            'release_year' => 2023,
        ],
        [
            'title' => 'Summer at Willow Creek',
            'plot' => 'Three childhood friends reunite at their hometown for one last summer before life takes them in different directions. Through laughter, tears, and adventures, they rediscover what friendship truly means.',
            'director' => 'Jennifer Walsh',
            'genres' => ['drama', 'coming-of-age'],
            'mood' => 'nostalgic',
            'release_year' => 2022,
        ],
        [
            'title' => 'Quantum Paradox',
            'plot' => 'A physicist accidentally creates a parallel universe and meets her alternate self. As the two realities begin to merge, they must work together to prevent both universes from collapsing.',
            'director' => 'Raj Patel',
            'genres' => ['sci-fi', 'thriller', 'mind-bending'],
            'mood' => 'cerebral',
            'release_year' => 2024,
        ],
        [
            'title' => 'The Courage Within',
            'plot' => 'A single mother working three jobs discovers she has superpowers but no time to be a hero. She must balance protecting her city with protecting her children while challenging what it means to be strong.',
            'director' => 'Keisha Williams',
            'genres' => ['action', 'family', 'superhero'],
            'mood' => 'inspiring',
            'release_year' => 2023,
        ],
        [
            'title' => 'Midnight in Marrakech',
            'plot' => 'An art thief planning one last heist in Morocco falls for the detective assigned to catch her. As the night unfolds, they engage in a cat-and-mouse game through the enchanting streets of Marrakech.',
            'director' => 'Zara Mansouri',
            'genres' => ['romance', 'thriller', 'adventure'],
            'mood' => 'romantic',
            'release_year' => 2022,
        ],
    ];

    public function definition(): array
    {
        static $index = 0;
        $movie = self::$movieData[$index % count(self::$movieData)];
        $index++;

        return [
            'title' => $movie['title'],
            'plot' => $movie['plot'],
            'director' => $movie['director'],
            'genres' => $movie['genres'],
            'mood' => $movie['mood'],
            'release_year' => $movie['release_year'],
            'rating' => fake()->randomFloat(1, 6.0, 9.5),
            'duration_minutes' => fake()->numberBetween(90, 180),
            // Remove 'embedding' => [] completely
        ];
    }
}
