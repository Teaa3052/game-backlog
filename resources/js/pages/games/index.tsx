import { Head } from '@inertiajs/react';

type Game = {
    id: number;
    title: string;
    genre: string;
    platform: string;
    thumbnail: string;
};

export default function GamesIndex({ games }: { games: Game[] }) {
    const listGames = games.map((game) => (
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
            </div>
        </>
    );
}
