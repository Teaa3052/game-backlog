import { Head } from '@inertiajs/react';

type Entry = {
    id: number;
    status: string;
    game: { title: string; thumbnail: string };
};

export default function BacklogIndex({ entries }: { entries: Entry[] }) {
    const listEntries = entries.map((entry) => (
        <div
            key={entry.id}
            className="overflow-hidden rounded-xl border border-sidebar-border/70"
        >
            <img
                src={entry.game.thumbnail}
                alt={entry.game.title}
                className="aspect-video w-full object-cover"
            />
            <div className="p-3">
                <h3>{entry.game.title}</h3>
                <p>{entry.status}</p>
            </div>
        </div>
    ));

    return (
        <>
            <Head title="My backlog" />
            <div className="flex flex-col gap-4 p-4">
                <div className="grid grid-cols-2 gap-3 md:grid-cols-4">
                    {listEntries}
                </div>
            </div>
        </>
    );
}
