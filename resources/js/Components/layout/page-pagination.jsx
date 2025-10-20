import {Link} from "@inertiajs/react";
import {Button} from "@/Components/ui/button.jsx";
import {ChevronLeft, ChevronRight} from "lucide-react";
import {cn} from "@/lib/utils.js";

export default function PagePagination({data, className = ""}){

    return (
        <div className={`${cn("flex items-center justify-center gap-2", className)}`}>
            {
                data.links.prev === null ? (
                    <Button
                        variant="outline"
                        size="icon"
                        onClick={() => {}}
                        disabled={true}>
                        <ChevronLeft className="h-4 w-4" />
                    </Button>
                ) : (
                    <Link href={data.links.prev ?? '#'}>
                        <Button
                            variant="outline"
                            size="icon"
                            onClick={() => {}}
                            disabled={false}>
                            <ChevronLeft className="h-4 w-4" />
                        </Button>
                    </Link>
                )
            }
            <span className="text-sm font-semibold text-gray-600">
                Page {data.meta.current_page} of {data.meta.last_page}
            </span>
            {
                data.links.next === null ? (
                    <Button
                        variant="outline"
                        size="icon"
                        onClick={() => {}}
                        disabled={true}>
                        <ChevronRight className="h-4 w-4" />
                    </Button>
                ) : (
                    <Link href={data.links.next ?? '#'}>
                        <Button
                            variant="outline"
                            size="icon"
                            onClick={() => {}}
                            disabled={false}>
                            <ChevronRight className="h-4 w-4" />
                        </Button>
                    </Link>
                )
            }
        </div>
    )
}
