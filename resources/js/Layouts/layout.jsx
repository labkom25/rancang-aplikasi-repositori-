import { Link } from "@inertiajs/react";

export default function Layout({ children }) {
    return (
        <>
            <header className="container mx-auto mt-2">
                <nav className="flex justify-between">
                    <div className="flex flex-row items-center space-x-1 group">
                        <div className="rounded-full group-hover:bg-[#AC72FB] group-active:bg-black h-2 w-2"></div>
                        <Link
                            href="/"
                            className="text-md font-semibold active:text-black hover:text-[#A86AFC]"
                        >
                            Home
                        </Link>
                    </div>
                    <div className="flex flex-row items-center space-x-1 group">
                        <div className="rounded-full group-hover:bg-[#AC72FB] group-active:bg-black h-2 w-2"></div>
                        <Link
                            href="/"
                            className="text-md font-semibold active:text-black hover:text-[#A86AFC]"
                        >
                            About Us
                        </Link>
                    </div>
                    <div className="flex flex-row items-center space-x-1 group">
                        <div className="rounded-full group-hover:bg-[#AC72FB] group-active:bg-black h-2 w-2"></div>
                        <Link
                            href="/"
                            className="text-md font-semibold active:text-black hover:text-[#A86AFC]"
                        >
                            Help
                        </Link>
                    </div>
                    <div className="flex flex-row items-center space-x-1 group">
                        <div className="rounded-full group-hover:bg-[#AC72FB] group-active:bg-black h-2 w-2"></div>
                        <Link
                            href="/"
                            className="text-md font-semibold active:text-black hover:text-[#A86AFC]"
                        >
                            Policies
                        </Link>
                    </div>
                    <div className="flex flex-row items-center space-x-1 group">
                        <div className="rounded-full group-hover:bg-[#AC72FB] group-active:bg-black h-2 w-2"></div>
                        <Link
                            href="/"
                            className="text-md font-semibold active:text-black hover:text-[#A86AFC]"
                        >
                            Statistics
                        </Link>
                    </div>
                    <div className="justify-end space-x-8">
                        <button className="rounded-lg ring-2 ring-black">
                            Sign In
                        </button>
                    </div>
                </nav>
            </header>

            <main>{children}</main>
        </>
    );
}
