import {Link, usePage} from "@inertiajs/react";
import {cn} from "@/lib/utils.js";

export function NavTabs({ items }) {
    const tabActive = usePage().props.tab

    return (
        <div
            className="grid w-full grid-cols-2 bg-muted md:w-auto md:flex items-center justify-center rounded-md p-1 text-muted-foreground gap-1"
            role="tablist"
            aria-orientation="horizontal">
            {items.map((item) => (
                <Link
                    key={item.href}
                    href={item.href}
                    className={cn(
                        'inline-flex bg-muted/90 items-center justify-center whitespace-nowrap rounded-sm px-3 py-1.5 text-sm font-medium ring-offset-background transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50',
                        tabActive === item.name && 'bg-background text-foreground shadow-sm'
                    )}>
                    {item.name}
                </Link>
            ))}
        </div>
    );
}
