import { Head, router } from '@inertiajs/react';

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
                <select
                    className="mt-2 rounded-md border px-2 py-1 text-sm"
                    value={entry.status}
                    onChange={(e) =>
                        router.patch(
                            `/backlog/${entry.id}`,
                            { status: e.target.value },
                            { preserveScroll: true },
                        )
                    }
                >
                    <option value="want_to_play">Want to play</option>
                    <option value="playing">Playing</option>
                    <option value="completed">Completed</option>
                    <option value="dropped">Dropped</option>
                </select>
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
