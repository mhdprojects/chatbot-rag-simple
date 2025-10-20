
export function TypingLoading({className = "", bubble = true,}) {
    const Dot = ({ delay = 0 }) => (
        <span
            className="inline-block h-1.5 w-1.5 rounded-full bg-foreground/60 opacity-30"
            style={{
                animation: "ti-bounce 1.2s infinite ease-in-out",
                animationDelay: `${delay}ms`,
            }}
        />
    );

    const content = (
        <div
            className={`flex items-end gap-1 [@media(prefers-reduced-motion:reduce)]:hidden ${className}`}
            aria-label="typing…"
            role="status"
        >
            <Dot delay={0} />
            <Dot delay={150} />
            <Dot delay={300} />
        </div>
    );

    if (!bubble) return content;

    return (
        <div className="">
            {content}
        </div>
    );
}
