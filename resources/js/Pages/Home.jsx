import { Head, Link } from "@inertiajs/react";
import Layout from "../Layouts/layout";
import Content from "../Components/Content";

function Home() {
    return (
        <div className="w-[1512px] h-[2606px] relative bg-[#edebf0]  overflow-hidden">
            <Head title="Home" />
            <div className="w-[1307px] h-[752px] left-[102px] top-[110px] absolute bg-white rounded-tl-[100px] rounded-tr-[100px] shadow-[3px_21px_25.799999237060547px_1px_rgba(20,19,19,0.25)]" />
            <div className="left-[421px] top-[25px] absolute text-[#a86afc] text-[15px] font-semibold font-['Poppins'] leading-snug">
                Home
            </div>
            <div className="px-5 py-3 left-[1220.14px] top-[15px] absolute bg-[#e68369]/0 rounded-[29px] border border-black justify-center items-center gap-2.5 inline-flex">
                <div className="text-black text-base font-semibold font-['Poppins'] leading-normal">
                    <Link replace href="/admin">
                        Sign In
                    </Link>
                </div>
            </div>
            <div className="w-[1512px] h-[1008px] left-0 top-[862px] absolute bg-[#d7eff8]" />
            <div className="h-40 px-12 py-[30px] left-[292px] top-[927px] absolute bg-[#6c90c9] rounded-[20px] flex-col justify-start items-start gap-2.5 inline-flex overflow-hidden">
                <div className="py-[19px] flex-col justify-center items-start flex">
                    <div className="w-[391px] text-[#f8f9ff] text-2xl font-semibold font-['Poppins'] leading-[33.60px]">
                        Last Additions
                    </div>
                    <div className="w-[646px] text-[#f8f9ff] text-xl font-normal font-['Poppins'] leading-7">
                        View items added to the repository in the past week.
                    </div>
                </div>
            </div>
            <div className="h-40 px-12 py-[30px] left-[292px] top-[1111px] absolute bg-[#6c90c9] rounded-[20px] flex-col justify-start items-start gap-2.5 inline-flex overflow-hidden">
                <div className="py-[5px] flex-col justify-center items-start flex">
                    <div className="w-[391px] text-[#f8f9ff] text-2xl font-semibold font-['Poppins'] leading-[33.60px]">
                        Search Repository
                    </div>
                    <div className="w-[819px] text-[#f8f9ff] text-xl font-normal font-['Poppins'] leading-7">
                        Search the repository using a full range of fields. Use
                        the search fields at the top of the page for a quick
                        search
                    </div>
                </div>
            </div>
            <div className="h-40 px-12 py-[30px] left-[292px] top-[1295px] absolute bg-[#6c90c9] rounded-[20px] flex-col justify-start items-start gap-2.5 inline-flex overflow-hidden">
                <div className="py-[19px] flex-col justify-center items-start flex">
                    <div className="w-[391px] text-[#f8f9ff] text-2xl font-semibold font-['Poppins'] leading-[33.60px]">
                        Browse Repository
                    </div>
                    <div className="w-[646px] text-[#f8f9ff] text-xl font-normal font-['Poppins'] leading-7">
                        Browse the items in the repository
                    </div>
                </div>
            </div>
            <div className="h-40 px-12 py-[30px] left-[292px] top-[1479px] absolute bg-[#6c90c9] rounded-[20px] flex-col justify-start items-start gap-2.5 inline-flex overflow-hidden">
                <div className="py-[19px] flex-col justify-center items-start flex">
                    <div className="w-[391px] text-[#f8f9ff] text-2xl font-semibold font-['Poppins'] leading-[33.60px]">
                        About Repository
                    </div>
                    <div className="w-[646px] text-[#f8f9ff] text-xl font-normal font-['Poppins'] leading-7">
                        More information about this site
                    </div>
                </div>
            </div>
            <div className="h-40 px-12 py-[30px] left-[292px] top-[1664px] absolute bg-[#6c90c9] rounded-[20px] flex-col justify-start items-start gap-2.5 inline-flex overflow-hidden">
                <div className="py-[19px] flex-col justify-center items-start flex">
                    <div className="w-[391px] text-[#f8f9ff] text-2xl font-semibold font-['Poppins'] leading-[33.60px]">
                        Repository Policies
                    </div>
                    <div className="w-[646px] text-[#f8f9ff] text-xl font-normal font-['Poppins'] leading-7">
                        policy for use of material in this repository
                    </div>
                </div>
            </div>
            <div className="w-[878px] h-[483px] left-[318px] top-[2102px] absolute bg-[#f7f7f7] rounded-[20px]" />
            <div className="left-[317px] top-[2051px] absolute text-black text-[25px] font-semibold font-['Poppins']">
                Downloads
            </div>
            <div className="w-[639px] h-[297px] left-[437px] top-[2169px] absolute">
                <div className="w-[596px] h-[297px] left-0 top-0 absolute">
                    <div className="left-[151px] top-[255px] absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                        Desember
                        <br />
                        2023
                    </div>
                    <div className="left-[284px] top-[255px] absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                        Januari
                        <br />
                        2024
                    </div>
                    <div className="left-0 top-0 absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                        10.000
                    </div>
                    <div className="left-[2px] top-[66px] absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                        8.000
                    </div>
                    <div className="left-[3px] top-[132px] absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                        3.000
                    </div>
                    <div className="left-[18px] top-[189px] absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                        0
                    </div>
                    <div className="left-[406px] top-[255px] absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                        Februari
                        <br />
                        2024
                    </div>
                    <div className="left-[538px] top-[255px] absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                        Maret
                        <br />
                        2024
                    </div>
                    <div className="w-[72px] h-[108px] left-[152px] top-[102px] absolute bg-[#34c759] rounded-tl-[13px] rounded-tr-[13px]" />
                    <div className="w-[72px] h-[133px] left-[276px] top-[77px] absolute bg-[#fd521b] rounded-tl-[13px] rounded-tr-[13px]" />
                    <div className="w-[72px] h-[189px] left-[400px] top-[21px] absolute bg-[#4cd7f6] rounded-tl-[13px] rounded-tr-[13px]" />
                    <div className="w-[72px] h-[90px] left-[524px] top-[120px] absolute bg-[#007aff] rounded-tl-[13px] rounded-tr-[13px]" />
                </div>
                <div className="w-[578px] h-[0px] left-[61px] top-[210px] absolute border-2 border-[#1e2a5e]"></div>
            </div>
            <div className="w-1.5 h-1.5 left-[407px] top-[33px] absolute bg-black rounded-full" />
            <div className="left-[502px] top-[25px] absolute">
                <div className="left-[14px] top-0 absolute text-black text-[15px] font-semibold font-['Poppins'] leading-snug">
                    About Us
                </div>
                <div className="w-1.5 h-1.5 left-0 top-[8px] absolute bg-[#ac72fb] rounded-full" />
            </div>
            <div className="left-[916px] top-[25px] absolute">
                <div className="left-[14px] top-0 absolute text-black text-[15px] font-semibold font-['Poppins'] leading-snug">
                    Statistic
                </div>
                <div className="w-1.5 h-1.5 left-0 top-[8px] absolute bg-[#ac72fb] rounded-full" />
            </div>
            <div className="left-[809px] top-[25px] absolute">
                <div className="left-[14px] top-0 absolute text-black text-[15px] font-semibold font-['Poppins'] leading-snug">
                    Policies
                </div>
                <div className="w-1.5 h-1.5 left-0 top-[8px] absolute bg-[#ac72fb] rounded-full" />
            </div>
            <div className="left-[725px] top-[25px] absolute">
                <div className="left-[14px] top-0 absolute text-black text-[15px] font-semibold font-['Poppins'] leading-snug">
                    Help
                </div>
                <div className="w-1.5 h-1.5 left-0 top-[8px] absolute bg-[#ac72fb] rounded-full" />
            </div>
            <div className="w-[70px] left-[620px] top-[25px] absolute">
                <div className="left-[14px] top-0 absolute text-black text-[15px] font-semibold font-['Poppins'] leading-snug">
                    Browse
                </div>
                <div className="w-1.5 h-1.5 left-0 top-[8px] absolute bg-[#ac72fb] rounded-full" />
            </div>
            <div className="w-[1200px] h-[553px] left-[157px] top-[210px] absolute">
                <div className="w-[1200px] h-[439px] left-0 top-0 absolute">
                    <div className="w-[607px] h-[439px] left-0 top-0 absolute">
                        <div className="w-[607px] left-0 top-0 absolute">
                            <span class="text-black text-6xl font-normal font-['Poppins'] leading-[90px]">
                                Selamat Datang
                                <br />
                                di{" "}
                            </span>
                            <span class="text-[#6c90c9] text-6xl font-bold font-['Poppins'] leading-[90px]">
                                Repository
                            </span>
                            <span class="text-[#6c90c9] text-6xl font-normal font-['Poppins'] leading-[90px]">
                                {" "}
                                <br />
                            </span>
                            <span class="text-[#6c90c9] text-6xl font-bold font-['Poppins'] leading-[90px]">
                                Informatika
                            </span>
                        </div>
                        <div className="w-[521px] left-0 top-[271px] absolute text-black text-sm font-normal font-['Poppins']">
                            Repositori Universitas Kuningan merupakan layanan
                            arsip online yang dikelola oleh perpustakaan
                            Universitas Kuningan. Dengan menggunakan EPrints
                            sebagai repositori, website ini didirikan untuk
                            mengumpulkan, mengelola, menyimpan, melestarikan dan
                            menyebarluaskansalinan digital hasil intelektual
                            Universitas Kuningan. Tujuan utama dari repositori
                            ini adalah untuk menyediakan dokumen jangka panjang,
                            akses terbuka dan dengan mudah mengambil koleksi
                            digital untuk mendukung proses belajar-mengajar.
                        </div>
                    </div>
                    <img
                        className="w-[600px] h-[362px] left-[600px] top-[41px] absolute"
                        src="/images/gambar.png"
                    />
                </div>
                <div className="h-[69px] px-5 py-2.5 left-[347px] top-[484px] absolute bg-[#d7eff8] rounded-[20px] flex-col justify-start items-start gap-2.5 inline-flex overflow-hidden">
                    <div className="self-stretch justify-start items-center gap-[280px] inline-flex">
                        <input
                            type="text"
                            className="text-center text-black text-base font-normal font-['Poppins'] leading-normal bg"
                            placeholder="Insert Keyword Here......"
                        />

                        <div className="px-[27px] py-3 bg-[#6c90c9] rounded-[18px] justify-start items-start gap-2.5 flex overflow-hidden">
                            <div className="w-[25px] h-[25px] pl-[3.12px] pr-[3.13px] pt-[3.12px] pb-[3.13px] justify-center items-center flex overflow-hidden" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    );
}

export default Home;
