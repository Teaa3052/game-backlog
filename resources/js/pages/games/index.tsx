import { Head, Link, router } from '@inertiajs/react';

type Game = {
    id: number;
    title: string;
    genre: string;
    platform: string;
    thumbnail: string;
};

type GamePage = {
    data: Game[];
    current_page: number;
    last_page: number;
    prev_page_url: string | null;
    next_page_url: string | null;
};

export default function GamesIndex({ games }: { games: GamePage }) {
    const listGames = games.data.map((game) => (
        <div
            key={game.id}
            className="overflow-hidden rounded-xl border border-sidebar-border/70"
        >
            <img
                src={game.thumbnail}
                alt={game.title}
                className="aspect-video w-full object-cover"
            />
            <div className="p-3">
                <h3>{game.title}</h3>
                <p>
                    {game.genre} | {game.platform}
                </p>
                <button
                    className="mt-2 rounded-md border px-3 py-1 text-sm"
                    onClick={() =>
                        router.post(
                            '/backlog',
                            { game_id: game.id },
                            { preserveScroll: true },
                        )
                    }
                >
                    Add to backlog
                </button>
            </div>
        </div>
    ));

    return (
        <>
            <Head title="Games" />
            <div className="flex flex-col gap-4 p-4">
                <div className="grid grid-cols-2 gap-3 md:grid-cols-4">
                    {listGames}
                </div>
                <div className="flex items-center justify-between">
                    {games.prev_page_url ? (
                        <Link href={games.prev_page_url}>Previous</Link>
                    ) : (
                        <span />
                    )}
                    <p>
                        {' '}
                        Page {games.current_page} of {games.last_page}{' '}
                    </p>
                    {games.next_page_url && (
                        <Link href={games.next_page_url}>Next</Link>
                    )}
                </div>
            </div>
        </>
    );
}
