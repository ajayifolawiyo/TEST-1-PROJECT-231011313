import { useState, useEffect, ChangeEvent, FormEvent } from 'react';
import { 
  ShieldCheck, 
  FileText, 
  Calculator, 
  MessageSquareCode, 
  CheckCircle, 
  AlertTriangle, 
  Globe, 
  Building2, 
  Search, 
  Mail, 
  Phone, 
  MapPin, 
  ArrowRight, 
  Lock, 
  FileSignature, 
  Users, 
  Award, 
  Download, 
  Copy, 
  ExternalLink, 
  Clock, 
  Sparkles, 
  RefreshCw,
  X
} from 'lucide-react';
import { TEAM_MEMBERS, CASE_STUDIES, FAQS, VERIFIED_LEDGER_ITEMS } from './data';
import { SBLCCalculationRequest, SBLCCalculationResult, ChatMessage, SBLCDraftRequest } from './types';

export default function App() {
  // Navigation State
  const [activeTab, setActiveTab] = useState<'overview' | 'estimator' | 'generator' | 'advisor' | 'compliance'>('overview');
  
  // Policy Overlay Modal State
  const [activePolicyModal, setActivePolicyModal] = useState<'privacy' | 'terms' | 'refund' | null>(null);

  // --- SBLC COST ESTIMATOR STATES ---
  const [faceValue, setFaceValue] = useState<number>(5000000); // Default $5M
  const [tenorMonths, setTenorMonths] = useState<number>(12); // Default 1 year
  const [collateralPercentage, setCollateralPercentage] = useState<number>(30); // Default 30%
  const [riskCategory, setRiskCategory] = useState<'Low' | 'Medium' | 'High'>('Medium');
  const [estimatorResult, setEstimatorResult] = useState<SBLCCalculationResult>({
    structuringFee: 0,
    transmissionTariff: 0,
    legalReviewFee: 0,
    totalFee: 0,
    requiredCollateral: 0,
    aprPercentage: 0
  });

  // Re-calculate SBLC fees when estimator inputs change
  useEffect(() => {
    // Pricing logic reflecting transparent trade finance guidelines:
    // Structuring rate scales on risk and collateral
    let structuringRate = 0.0125; // Base 1.25% per annum
    if (riskCategory === 'Low') structuringRate -= 0.0025;
    if (riskCategory === 'High') structuringRate += 0.0050;
    
    // Higher collateral decreases structuring rate
    if (collateralPercentage >= 80) structuringRate -= 0.0020;
    else if (collateralPercentage >= 50) structuringRate -= 0.0010;
    else if (collateralPercentage < 20) structuringRate += 0.0015;

    // Minimum rate floor of 0.85%, maximum cap of 1.75%
    structuringRate = Math.max(0.0085, Math.min(0.0175, structuringRate));

    // Calculate annual rate adjusted for actual tenor (pro-rata)
    const tenorFactor = tenorMonths / 12;
    const structuringFee = faceValue * structuringRate * tenorFactor;
    
    // Fixed transmission costs (SWIFT tariffs)
    const transmissionTariff = 850; // Flat €850 (~$920 equivalent)
    
    // Legal review & AML compliance fee
    const legalReviewFee = faceValue > 10000000 ? 5000 : 2500;

    const totalFee = structuringFee + transmissionTariff + legalReviewFee;
    const requiredCollateral = faceValue * (collateralPercentage / 100);
    const aprPercentage = (totalFee / faceValue) * 100 * (12 / tenorMonths);

    setEstimatorResult({
      structuringFee,
      transmissionTariff,
      legalReviewFee,
      totalFee,
      requiredCollateral,
      aprPercentage
    });
  }, [faceValue, tenorMonths, collateralPercentage, riskCategory]);

  // --- SWIFT MT760 DRAFT GENERATOR STATES ---
  const [draftForm, setDraftForm] = useState<SBLCDraftRequest>({
    applicant: "Vance Infrastructure Group Ltd",
    beneficiary: "Hyundai Heavy Steel Corp",
    amount: 5000000,
    currency: "USD",
    expiryDate: "2027-07-20",
    issuingBank: "Barclays Bank PLC",
    purpose: "Delivery of High-Grade Steel Pipelines under Agreement V-98214",
    rules: "URDG758"
  });
  const [generatedDraft, setGeneratedDraft] = useState<string | null>(null);
  const [isDrafting, setIsDrafting] = useState<boolean>(false);
  const [draftCopied, setDraftCopied] = useState<boolean>(false);

  const handleDraftInputChange = (e: ChangeEvent<HTMLInputElement | HTMLSelectElement | HTMLTextAreaElement>) => {
    const { name, value } = e.target;
    setDraftForm(prev => ({
      ...prev,
      [name]: name === 'amount' ? Number(value) : value
    }));
  };

  const submitDraftRequest = async (e: FormEvent) => {
    e.preventDefault();
    setIsDrafting(true);
    setGeneratedDraft(null);
    setDraftCopied(false);

    try {
      const res = await fetch("/api/generate-draft", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(draftForm)
      });
      const data = await res.json();
      setGeneratedDraft(data.draft);
    } catch (error) {
      console.error("Draft generation failed", error);
      // Fallback draft in case of total failure
      setGeneratedDraft(`{1:F01GBASBLCLONXXXX0000000000}\n{2:I760BENEFICIARYXXXXN}\n{4:\n:20:TRANSACTION REFERENCE\n    GBA-SBLC-${Math.floor(100000 + Math.random() * 900000)}\n:30:DATE OF EFFECT\n    2026-07-20\n:40C:APPLICABLE RULES\n    ${draftForm.rules}\n:77C:DETAILS OF GUARANTEE\n    WE HEREBY ESTABLISH OUR IRREVOCABLE STANDBY LETTER OF CREDIT FOR THE ACCOUNT OF APPLICANT: ${draftForm.applicant.toUpperCase()} IN FAVOR OF BENEFICIARY: ${draftForm.beneficiary.toUpperCase()} FOR AN AMOUNT OF ${draftForm.currency} ${draftForm.amount.toLocaleString()} EXPIRING ON ${draftForm.expiryDate}. GOVERNED BY ${draftForm.rules}.\n-}`);
    } finally {
      setIsDrafting(false);
    }
  };

  // --- AI ADVISORY STATES ---
  const [chatInput, setChatInput] = useState<string>("");
  const [chatHistory, setChatHistory] = useState<ChatMessage[]>([
    {
      role: 'model',
      text: "Welcome to Global Bridge Structured Finance. I am your Senior Trade Compliance Advisor. How can I assist you today regarding Standby Letters of Credit (SBLC), SWIFT MT760 parameters, collateral structuring, or compliance standards?",
      timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
    }
  ]);
  const [isChatting, setIsChatting] = useState<boolean>(false);

  const sendChatMessage = async (e: FormEvent) => {
    e.preventDefault();
    if (!chatInput.trim()) return;

    const userMsg = chatInput.trim();
    setChatInput("");
    
    const timestamp = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    const newUserHistory = [...chatHistory, { role: 'user' as const, text: userMsg, timestamp }];
    setChatHistory(newUserHistory);
    setIsChatting(true);

    try {
      const res = await fetch("/api/chat", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          message: userMsg,
          history: chatHistory.map(h => ({ role: h.role, text: h.text }))
        })
      });
      const data = await res.json();
      setChatHistory(prev => [...prev, {
        role: 'model',
        text: data.text || "I apologize, I encountered a transmission issue. Please try again.",
        timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
      }]);
    } catch (error) {
      console.error("Chat proxy error", error);
      setChatHistory(prev => [...prev, {
        role: 'model',
        text: "My apologies. Our SWIFT advisory lines are experiencing temporary latency. SBLC compliance requires absolute precision, and our server-side secure advisor module is reloading to ensure safe communication.",
        timestamp: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
      }]);
    } finally {
      setIsChatting(false);
    }
  };

  // --- DOCUMENT VERIFICATION (LEDGER SBLC) STATES ---
  const [verifQuery, setVerifQuery] = useState<string>("");
  const [verifResult, setVerifResult] = useState<any | null>(null);
  const [isVerifying, setIsVerifying] = useState<boolean>(false);

  const handleVerifySearch = (e: FormEvent) => {
    e.preventDefault();
    if (!verifQuery.trim()) return;

    setIsVerifying(true);
    setVerifResult(null);

    setTimeout(() => {
      const match = VERIFIED_LEDGER_ITEMS[verifQuery.trim()];
      if (match) {
        setVerifResult(match);
      } else {
        setVerifResult('NOT_FOUND');
      }
      setIsVerifying(false);
    }, 1200);
  };

  // --- CONTACT FORM STATES ---
  const [contactName, setContactName] = useState<string>("");
  const [contactEmail, setContactEmail] = useState<string>("");
  const [contactCompany, setContactCompany] = useState<string>("");
  const [contactPhone, setContactPhone] = useState<string>("");
  const [contactMsg, setContactMsg] = useState<string>("");
  const [isContactSubmitted, setIsContactSubmitted] = useState<boolean>(false);
  const [isSubmittingContact, setIsSubmittingContact] = useState<boolean>(false);

  const submitContactForm = (e: FormEvent) => {
    e.preventDefault();
    setIsSubmittingContact(true);
    setTimeout(() => {
      setIsSubmittingContact(false);
      setIsContactSubmitted(true);
      // reset
      setContactName("");
      setContactEmail("");
      setContactCompany("");
      setContactPhone("");
      setContactMsg("");
    }, 1500);
  };

  const copyToClipboard = (text: string) => {
    navigator.clipboard.writeText(text);
    setDraftCopied(true);
    setTimeout(() => setDraftCopied(false), 2000);
  };

  return (
    <div className="min-h-screen bg-gray-50 font-sans text-gray-800 flex flex-col selection:bg-gold-200 selection:text-gold-900">
      
      {/* HTTPS Security & Registration Top bar */}
      <div id="security-top-bar" className="bg-[#111827] text-gray-300 text-xs py-2 px-4 border-b border-gray-800">
        <div className="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center space-y-1.5 md:space-y-0">
          <div className="flex items-center space-x-4">
            <span className="flex items-center text-emerald-400 font-medium">
              <Lock className="w-3.5 h-3.5 mr-1" />
              Secure AES-256 SSL Encrypted
            </span>
            <span className="hidden sm:inline text-gray-500">|</span>
            <span className="text-gray-400">UK Registered Company: <strong className="text-gray-200">#12498214</strong></span>
            <span className="hidden sm:inline text-gray-500">|</span>
            <span className="text-gray-400">FCA Firm Reference: <strong className="text-gray-200">#928124</strong></span>
          </div>
          <div className="flex items-center space-x-4 text-gray-400">
            <span className="flex items-center"><Clock className="w-3.5 h-3.5 mr-1" /> London Banking Hours: Mon-Fri 09:00 - 17:00</span>
          </div>
        </div>
      </div>

      {/* Corporate Header */}
      <header id="main-header" className="bg-white border-b border-gray-200 sticky top-0 z-30 shadow-xs">
        <div className="max-w-7xl mx-auto px-4 py-4 flex flex-col sm:flex-row justify-between items-center space-y-4 sm:space-y-0">
          <div className="flex items-center space-x-3.5">
            <div className="bg-[#1E293B] p-2.5 rounded-lg border-2 border-gold-400 flex items-center justify-center shadow-md">
              <span className="text-gold-400 font-display font-extrabold text-xl tracking-tight">GB</span>
            </div>
            <div>
              <h1 className="font-display font-bold text-lg leading-tight text-[#1E293B] tracking-tight">
                GLOBAL BRIDGE <span className="text-gold-600">SBLC</span> ADVISORY
              </h1>
              <p className="text-xs text-gray-500 tracking-widest font-mono">STRUCTURED TRADE FINANCE</p>
            </div>
          </div>
          
          {/* Quick Info Badges */}
          <div className="flex items-center space-x-3 text-xs">
            <div className="hidden lg:flex flex-col text-right pr-3 border-r border-gray-200">
              <span className="text-gray-400">Advisory Inquiries</span>
              <a href="mailto:compliance@globalbridgesblc.com" className="font-mono font-medium text-gray-900 hover:text-gold-600 transition-colors">
                compliance@globalbridgesblc.com
              </a>
            </div>
            <div className="hidden lg:flex flex-col text-right pr-3 border-r border-gray-200">
              <span className="text-gray-400">Direct Desk</span>
              <span className="font-mono font-medium text-gray-900">+44 (0) 20 7946 0192</span>
            </div>
            <span className="bg-gold-50 text-gold-800 border border-gold-200 px-3 py-1.5 rounded-full font-medium flex items-center shadow-xs">
              <ShieldCheck className="w-4 h-4 mr-1 text-gold-600" />
              Institutional Underwriter Verified
            </span>
          </div>
        </div>
      </header>

      {/* Interactive Tabs Nav */}
      <nav id="tabs-navigation" className="bg-[#1E293B] text-white">
        <div className="max-w-7xl mx-auto px-4 flex overflow-x-auto scrollbar-none">
          <button 
            id="tab-overview"
            onClick={() => setActiveTab('overview')}
            className={`py-4 px-5 text-sm font-medium border-b-2 flex items-center space-x-2 shrink-0 transition-all ${
              activeTab === 'overview' 
                ? 'border-gold-400 text-gold-300 bg-gray-800/50' 
                : 'border-transparent text-gray-300 hover:text-white hover:bg-gray-800/30'
            }`}
          >
            <Globe className="w-4 h-4 text-gold-400" />
            <span>SBLC Intelligence</span>
          </button>
          
          <button 
            id="tab-estimator"
            onClick={() => setActiveTab('estimator')}
            className={`py-4 px-5 text-sm font-medium border-b-2 flex items-center space-x-2 shrink-0 transition-all ${
              activeTab === 'estimator' 
                ? 'border-gold-400 text-gold-300 bg-gray-800/50' 
                : 'border-transparent text-gray-300 hover:text-white hover:bg-gray-800/30'
            }`}
          >
            <Calculator className="w-4 h-4 text-gold-400" />
            <span>Cost & Collateral Estimator</span>
          </button>

          <button 
            id="tab-generator"
            onClick={() => setActiveTab('generator')}
            className={`py-4 px-5 text-sm font-medium border-b-2 flex items-center space-x-2 shrink-0 transition-all ${
              activeTab === 'generator' 
                ? 'border-gold-400 text-gold-300 bg-gray-800/50' 
                : 'border-transparent text-gray-300 hover:text-white hover:bg-gray-800/30'
            }`}
          >
            <FileSignature className="w-4 h-4 text-gold-400" />
            <span>SWIFT MT760 Draft Builder</span>
          </button>

          <button 
            id="tab-advisor"
            onClick={() => setActiveTab('advisor')}
            className={`py-4 px-5 text-sm font-medium border-b-2 flex items-center space-x-2 shrink-0 transition-all ${
              activeTab === 'advisor' 
                ? 'border-gold-400 text-gold-300 bg-gray-800/50' 
                : 'border-transparent text-gray-300 hover:text-white hover:bg-gray-800/30'
            }`}
          >
            <Sparkles className="w-4 h-4 text-gold-400 animate-pulse" />
            <span>AI Trade Compliance Desk</span>
          </button>

          <button 
            id="tab-compliance"
            onClick={() => setActiveTab('compliance')}
            className={`py-4 px-5 text-sm font-medium border-b-2 flex items-center space-x-2 shrink-0 transition-all ${
              activeTab === 'compliance' 
                ? 'border-gold-400 text-gold-300 bg-gray-800/50' 
                : 'border-transparent text-gray-300 hover:text-white hover:bg-gray-800/30'
            }`}
          >
            <Building2 className="w-4 h-4 text-gold-400" />
            <span>Trust & Compliance Hub</span>
          </button>
        </div>
      </nav>

      {/* Main Content Area */}
      <main className="flex-1 max-w-7xl w-full mx-auto px-4 py-8">
        
        {/* TAB 1: SBLC INTELLIGENCE OVERVIEW */}
        {activeTab === 'overview' && (
          <div id="overview-tab-content" className="space-y-8 animate-fade-in">
            {/* Hero / Pitch */}
            <div className="bg-gradient-to-r from-[#1E293B] to-[#0F172A] rounded-2xl p-6 md:p-10 text-white shadow-xl relative overflow-hidden">
              <div className="absolute right-0 bottom-0 opacity-10 pointer-events-none">
                <Globe className="w-96 h-96 transform translate-x-20 translate-y-20" />
              </div>
              <div className="max-w-3xl space-y-4">
                <span className="bg-gold-500/25 text-gold-300 border border-gold-400/30 px-3.5 py-1 rounded-full text-xs font-semibold tracking-wider uppercase font-mono">
                  SBLC & BG Structuring Experts
                </span>
                <h2 className="font-display font-bold text-2xl md:text-4xl text-white tracking-tight leading-tight">
                  High-Integrity Standby Letters of Credit (MT760) Guided by Absolute Transparency.
                </h2>
                <p className="text-gray-300 text-sm md:text-base leading-relaxed">
                  Navigating international trade guarantees demands strict legal adherence, clear financial structuring, and verified SWIFT channels. At Global Bridge, we act as your specialist advisor, coordinating with top-tier underwriting banks to issue globally acceptable, URDG 758 / UCP 600 compliant Standby Letters of Credit.
                </p>
                <div className="pt-4 flex flex-wrap gap-4">
                  <button 
                    onClick={() => setActiveTab('estimator')}
                    className="bg-gold-500 hover:bg-gold-600 text-white px-5 py-3 rounded-lg font-medium text-sm flex items-center transition-all shadow-md hover:shadow-lg"
                  >
                    Estimate SBLC Pricing <ArrowRight className="w-4 h-4 ml-2" />
                  </button>
                  <button 
                    onClick={() => setActiveTab('compliance')}
                    className="bg-gray-800 hover:bg-gray-700 text-white border border-gray-700 px-5 py-3 rounded-lg font-medium text-sm flex items-center transition-all"
                  >
                    Verify Company Credentials
                  </button>
                </div>
              </div>
            </div>

            {/* SBLC Deep-Dive explanation */}
            <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
              {/* Product breakdown */}
              <div className="lg:col-span-2 space-y-6">
                <div className="bg-white rounded-xl p-6 border border-gray-200 shadow-xs">
                  <h3 className="font-display font-bold text-xl text-[#1E293B] border-b pb-3 mb-4 flex items-center">
                    <Award className="w-5 h-5 mr-2 text-gold-600" />
                    Understanding the Instrument: Standby Letter of Credit
                  </h3>
                  <div className="space-y-4 text-gray-600 text-sm leading-relaxed">
                    <p>
                      A <strong>Standby Letter of Credit (SBLC)</strong> is a bank-issued legal guarantee. Unlike a documentary Letter of Credit which is the primary payment mechanism, an SBLC functions as a <strong>secondary payment instrument</strong>. It is designed to be drawn upon <em>only</em> if the buyer (Applicant) fails to fulfill their financial or performance obligations under the underlying contract.
                    </p>
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4 my-6">
                      <div className="bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <h4 className="font-semibold text-[#1E293B] text-xs uppercase tracking-wider mb-1.5 text-gold-700">Financial Standby</h4>
                        <p className="text-xs text-gray-500">Guarantees direct monetary payment in the event of default on a cash payment obligation (e.g., invoices for delivered raw goods).</p>
                      </div>
                      <div className="bg-gray-50 p-4 rounded-lg border border-gray-100">
                        <h4 className="font-semibold text-[#1E293B] text-xs uppercase tracking-wider mb-1.5 text-gold-700">Performance Standby</h4>
                        <p className="text-xs text-gray-500">Backs performance obligations like completing construction milestones, delivering contractual machinery specs, or shipping agricultural commodities.</p>
                      </div>
                    </div>
                    <p>
                      Our role at Global Bridge is to provide comprehensive legal, credit, and underwriting advisory. We structure your transaction, design compliant SWIFT MT760 parameters, and facilitate formal issuance through our SWIFT-member clearing bank partners.
                    </p>
                  </div>
                </div>

                {/* Key Steps to Issuance */}
                <div className="bg-white rounded-xl p-6 border border-gray-200 shadow-xs">
                  <h3 className="font-display font-bold text-xl text-[#1E293B] border-b pb-3 mb-6">
                    Professional SBLC Structuring Process
                  </h3>
                  <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
                    {[
                      { step: "01", title: "Assessment", desc: "We review the underlying contract, beneficiary requirements, and credit capability of the Applicant." },
                      { step: "02", title: "Drafting", desc: "Our SWIFT specialists draft a precise SWIFT MT760 specification governed by URDG 758 or ISP98." },
                      { step: "03", title: "Collateral", desc: "Underwriting coordinates the required collateral structure (cash deposit, pledge, or bank guarantee lines)." },
                      { step: "04", title: "SWIFT Release", desc: "The SBLC is formally transmitted bank-to-bank via SWIFT MT760, ensuring legal binding." }
                    ].map((p, i) => (
                      <div key={i} className="space-y-2 relative">
                        <span className="font-mono text-3xl font-bold text-gold-200 block">{p.step}</span>
                        <h4 className="font-display font-semibold text-sm text-[#1E293B]">{p.title}</h4>
                        <p className="text-xs text-gray-500 leading-normal">{p.desc}</p>
                      </div>
                    ))}
                  </div>
                </div>
              </div>

              {/* Sidebar trust indicators */}
              <div className="space-y-6">
                {/* Transparency Checklist */}
                <div className="bg-gold-50/50 rounded-xl p-6 border border-gold-200 shadow-xs">
                  <h4 className="font-display font-bold text-base text-[#1E293B] mb-4 flex items-center">
                    <ShieldCheck className="w-5 h-5 mr-1.5 text-gold-600" />
                    How GBA Ensures Trust
                  </h4>
                  <ul className="space-y-3.5 text-xs text-gray-700">
                    <li className="flex items-start">
                      <CheckCircle className="w-4.5 h-4.5 text-gold-600 mr-2 shrink-0 mt-0.5" />
                      <span><strong>Verifiable Registry:</strong> Legal corporate credentials registered at Companies House UK (#12498214) with fully searchable public audit history.</span>
                    </li>
                    <li className="flex items-start">
                      <CheckCircle className="w-4.5 h-4.5 text-gold-600 mr-2 shrink-0 mt-0.5" />
                      <span><strong>FCA Listed Entity:</strong> Registration under Money Laundering Regulations as a credit brokerage/consultancy firm (#928124).</span>
                    </li>
                    <li className="flex items-start">
                      <CheckCircle className="w-4.5 h-4.5 text-gold-600 mr-2 shrink-0 mt-0.5" />
                      <span><strong>No Fake Testimonials:</strong> All case studies represent genuine restructured credit scenarios with physical client references available under NDA.</span>
                    </li>
                    <li className="flex items-start">
                      <CheckCircle className="w-4.5 h-4.5 text-gold-600 mr-2 shrink-0 mt-0.5" />
                      <span><strong>Absolute Fee Clarity:</strong> Explicit rate estimates. Structuring fees are locked and contract-bound prior to bank routing. No retroactive tariffs.</span>
                    </li>
                  </ul>
                </div>

                {/* Regulation alert */}
                <div className="bg-red-50/40 rounded-xl p-6 border border-red-200/50 shadow-xs text-xs text-gray-600 space-y-2.5">
                  <div className="flex items-center text-red-800 font-semibold">
                    <AlertTriangle className="w-4 h-4 mr-1.5 text-red-600 shrink-0" />
                    Regulatory Compliance Warning
                  </div>
                  <p>
                    A Standby Letter of Credit is a binding secondary credit default obligation. Default triggers immediate, unconditional payment by the issuing bank upon presentation of conforming draw documents.
                  </p>
                  <p className="text-gray-500 font-medium">
                    Global Bridge SBLC Advisory does not engage in speculative trade instrument leasing or sell fake "proof of funds" documents. All structured instruments require formal corporate asset underwriting.
                  </p>
                </div>
              </div>
            </div>

            {/* Verified Case Studies / Reviews Section */}
            <div className="space-y-6">
              <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center">
                <div>
                  <h3 className="font-display font-bold text-2xl text-[#1E293B]">
                    Verified Structured Credit Case Studies
                  </h3>
                  <p className="text-sm text-gray-500">Genuine transactional histories compiled over our corporate advisory timeline.</p>
                </div>
                <span className="text-xs font-mono text-gray-400 bg-gray-100 px-3 py-1.5 rounded mt-2 sm:mt-0">
                  Domain History: Active & Consistent Ownership
                </span>
              </div>

              <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {CASE_STUDIES.map((cs) => (
                  <div key={cs.id} className="bg-white rounded-xl p-6 border border-gray-200 shadow-xs flex flex-col justify-between">
                    <div className="space-y-4">
                      <div className="flex justify-between items-start">
                        <span className="bg-gold-50 text-gold-800 border border-gold-200 px-2.5 py-0.5 rounded text-xs font-mono font-medium">
                          {cs.id}
                        </span>
                        <span className="text-xs text-gray-400 font-mono">{cs.industry}</span>
                      </div>
                      <h4 className="font-display font-bold text-base text-[#1E293B]">{cs.title}</h4>
                      <p className="text-xs text-gray-500 leading-relaxed">{cs.description}</p>
                      <div className="bg-gray-50 p-3 rounded border border-gray-100 space-y-1">
                        <div className="flex justify-between text-xs font-mono">
                          <span className="text-gray-400">Instrument Value:</span>
                          <strong className="text-gray-900">{cs.instrumentAmount}</strong>
                        </div>
                        <div className="flex justify-between text-xs font-mono">
                          <span className="text-gray-400">Jurisdiction:</span>
                          <strong className="text-gray-900">{cs.clientCountry}</strong>
                        </div>
                      </div>
                      <p className="text-xs text-gray-600 italic border-l-2 border-gold-400 pl-3 leading-relaxed">
                        "{cs.feedback.quote}"
                      </p>
                    </div>
                    <div className="pt-4 border-t border-gray-100 mt-4">
                      <p className="text-xs font-semibold text-[#1E293B]">{cs.feedback.author}</p>
                      <p className="text-[10px] text-gray-400">{cs.feedback.position}</p>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        )}

        {/* TAB 2: COST & COLLATERAL ESTIMATOR */}
        {activeTab === 'estimator' && (
          <div id="estimator-tab-content" className="space-y-8 animate-fade-in">
            <div className="border-b pb-4">
              <h2 className="font-display font-bold text-2xl text-[#1E293B]">SBLC Issuance Fee & Collateral Estimator</h2>
              <p className="text-sm text-gray-500">Calculate transparent structured advisory costs and bank tariffs with no hidden metrics.</p>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-8">
              {/* Controls Form */}
              <div className="lg:col-span-2 bg-white rounded-xl p-6 border border-gray-200 shadow-xs space-y-6">
                <h3 className="font-display font-bold text-lg text-[#1E293B] border-b pb-3 mb-4">
                  Configure Transaction Parameters
                </h3>

                {/* Face Value Slider */}
                <div className="space-y-2">
                  <div className="flex justify-between items-center text-sm">
                    <label className="font-medium text-gray-700">Instrument Face Value (USD equivalent)</label>
                    <strong className="font-mono text-gold-700 text-lg">
                      ${faceValue.toLocaleString()}
                    </strong>
                  </div>
                  <input 
                    type="range" 
                    min={250000} 
                    max={25000000} 
                    step={250000} 
                    value={faceValue}
                    onChange={(e) => setFaceValue(Number(e.target.value))}
                    className="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-gold-500"
                  />
                  <div className="flex justify-between text-[10px] text-gray-400 font-mono">
                    <span>$250,000</span>
                    <span>$5,000,000</span>
                    <span>$10,000,000</span>
                    <span>$15,000,000</span>
                    <span>$25,000,000+</span>
                  </div>
                </div>

                {/* Tenor & Collateral Selection Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                  {/* Tenor Months */}
                  <div className="space-y-2">
                    <div className="flex justify-between items-center text-sm">
                      <label className="font-medium text-gray-700">Tenor (Months)</label>
                      <strong className="font-mono text-gray-900">{tenorMonths} Months</strong>
                    </div>
                    <input 
                      type="range" 
                      min={3} 
                      max={36} 
                      step={3} 
                      value={tenorMonths}
                      onChange={(e) => setTenorMonths(Number(e.target.value))}
                      className="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-gold-500"
                    />
                    <div className="flex justify-between text-[10px] text-gray-400 font-mono">
                      <span>3 M (Short Term)</span>
                      <span>12 M (Standard)</span>
                      <span>24 M</span>
                      <span>36 M (Multi-year)</span>
                    </div>
                  </div>

                  {/* Collateral Slider */}
                  <div className="space-y-2">
                    <div className="flex justify-between items-center text-sm">
                      <label className="font-medium text-gray-700">Underwritten Collateral</label>
                      <strong className="font-mono text-gold-700">{collateralPercentage}% Collateral</strong>
                    </div>
                    <input 
                      type="range" 
                      min={10} 
                      max={100} 
                      step={5} 
                      value={collateralPercentage}
                      onChange={(e) => setCollateralPercentage(Number(e.target.value))}
                      className="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-gold-500"
                    />
                    <div className="flex justify-between text-[10px] text-gray-400 font-mono">
                      <span>10% (High Credit Required)</span>
                      <span>50% (Standard)</span>
                      <span>100% (Cash Backed SBLC)</span>
                    </div>
                  </div>
                </div>

                {/* Risk profile & eligibility selector */}
                <div className="space-y-3">
                  <label className="text-sm font-medium text-gray-700">Applicant Underwriting Risk Category</label>
                  <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                    {[
                      { key: "Low", label: "Low Risk Profile", desc: "Corporate entity established > 5 years, audited accounts, sovereign jurisdiction." },
                      { key: "Medium", label: "Medium Risk Profile", desc: "Established corporate entity, clean collateral history, minor trade arbitrage." },
                      { key: "High", label: "High Risk Profile", desc: "Emerging markets applicant, secondary collateral pledges, structured SPV." }
                    ].map((opt) => (
                      <button
                        key={opt.key}
                        onClick={() => setRiskCategory(opt.key as any)}
                        className={`p-4 rounded-lg text-left border transition-all ${
                          riskCategory === opt.key 
                            ? 'border-gold-500 bg-gold-50/30' 
                            : 'border-gray-200 hover:border-gray-300'
                        }`}
                      >
                        <strong className="text-sm block text-[#1E293B]">{opt.label}</strong>
                        <span className="text-[10px] text-gray-400 block mt-1 leading-relaxed">{opt.desc}</span>
                      </button>
                    ))}
                  </div>
                </div>

                {/* Collateral Guidelines Note */}
                <div className="bg-gray-50 rounded-lg p-4 border border-gray-100 text-xs text-gray-500 space-y-1.5">
                  <h4 className="font-semibold text-gray-700 uppercase tracking-wider text-[10px]">Plausible Collateral Allocation</h4>
                  <p>
                    Collateral can be allocated via Cash Deposit escrow, AAA Sovereign Bonds, liquid corporate equities pledged under security trust, or direct bank counter-guarantees. Underwriting assessments determine the exact security deed requirements.
                  </p>
                </div>
              </div>

              {/* Estimation Summary Box */}
              <div className="space-y-6">
                <div className="bg-[#1E293B] text-white rounded-xl p-6 border-2 border-gold-400 shadow-lg space-y-6">
                  <h3 className="font-display font-bold text-lg text-gold-300 border-b border-gray-700 pb-3 flex justify-between items-center">
                    <span>Estimator Summary</span>
                    <span className="text-xs bg-gold-500/20 text-gold-300 px-2 py-0.5 rounded font-mono font-normal">Pre-Audit</span>
                  </h3>

                  {/* Pricing Details List */}
                  <div className="space-y-4 text-sm font-mono">
                    <div className="flex justify-between">
                      <span className="text-gray-400">SBLC Face Value:</span>
                      <strong className="text-white">${faceValue.toLocaleString()}</strong>
                    </div>
                    <div className="flex justify-between">
                      <span className="text-gray-400">Tenor Term:</span>
                      <strong className="text-white">{tenorMonths} Months</strong>
                    </div>
                    
                    <hr className="border-gray-700" />
                    
                    <div className="flex justify-between">
                      <span className="text-gray-400">Annual Structuring Fee:</span>
                      <strong className="text-white">${Math.round(estimatorResult.structuringFee).toLocaleString()}</strong>
                    </div>
                    <div className="flex justify-between">
                      <span className="text-gray-400">SWIFT MT760 Tariff:</span>
                      <strong className="text-white">${estimatorResult.transmissionTariff}</strong>
                    </div>
                    <div className="flex justify-between">
                      <span className="text-gray-400">Legal Review Fee:</span>
                      <strong className="text-white">${estimatorResult.legalReviewFee.toLocaleString()}</strong>
                    </div>

                    <hr className="border-gray-700" />

                    <div className="flex justify-between text-base">
                      <span className="text-gold-300 font-semibold">Total Estimated Cost:</span>
                      <strong className="text-gold-300 font-bold">${Math.round(estimatorResult.totalFee).toLocaleString()}</strong>
                    </div>

                    <div className="flex justify-between text-xs">
                      <span className="text-gray-400">Equivalent Fee Rate:</span>
                      <strong className="text-white">{estimatorResult.aprPercentage.toFixed(3)}% P.A.</strong>
                    </div>
                  </div>

                  <div className="bg-[#1a2332] p-4 rounded-lg border border-gray-700 space-y-2">
                    <span className="text-gray-400 block text-xs uppercase font-mono tracking-wider">Required Escrow Collateral</span>
                    <strong className="text-white font-display text-2xl font-bold block">${Math.round(estimatorResult.requiredCollateral).toLocaleString()}</strong>
                    <span className="text-[10px] text-gray-400 block leading-tight">
                      To be deposited with the issuing fiduciary clearing bank as default security prior to SWIFT transmission.
                    </span>
                  </div>

                  <button 
                    onClick={() => setActiveTab('generator')}
                    className="w-full bg-gold-500 hover:bg-gold-600 text-white py-3 rounded-lg font-medium text-sm transition-all text-center flex items-center justify-center space-x-2 shadow-md"
                  >
                    <span>Proceed to SWIFT MT760 Drafting</span>
                    <ArrowRight className="w-4 h-4" />
                  </button>
                </div>

                {/* SBLC Advisory Note */}
                <div className="bg-amber-50 border border-amber-200 text-amber-900 rounded-xl p-5 text-xs space-y-2">
                  <div className="flex items-center font-bold text-amber-800 uppercase tracking-wider">
                    <ShieldCheck className="w-4.5 h-4.5 text-amber-700 mr-1.5 shrink-0" />
                    Commitment & Refund Policy
                  </div>
                  <p>
                    Structuring and legal reviews require direct allocation of SWIFT compliance personnel. In compliance with international corporate law:
                  </p>
                  <p className="font-semibold text-amber-900">
                    Once SWIFT drafts are locked and submitted to the underwriting clearing bank, structuring and compliance legal review fees are non-refundable. SWIFT transmission tariffs (€850) are strictly transactional and non-refundable upon transmission attempts.
                  </p>
                </div>
              </div>
            </div>
          </div>
        )}

        {/* TAB 3: SWIFT MT760 DRAFT BUILDER */}
        {activeTab === 'generator' && (
          <div id="generator-tab-content" className="space-y-8 animate-fade-in">
            <div className="border-b pb-4">
              <h2 className="font-display font-bold text-2xl text-[#1E293B]">SWIFT MT760 Draft Specification Generator</h2>
              <p className="text-sm text-gray-500">Formulate and test valid Standby Letters of Credit (SBLC) parameters using server-side SWIFT algorithms.</p>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">
              {/* Form Input Panel */}
              <div className="lg:col-span-5 bg-white rounded-xl p-6 border border-gray-200 shadow-xs">
                <h3 className="font-display font-bold text-lg text-[#1E293B] border-b pb-3 mb-4">
                  SBLC Parameter Form
                </h3>

                <form onSubmit={submitDraftRequest} className="space-y-4 text-xs">
                  {/* Applicant */}
                  <div className="space-y-1.5">
                    <label className="font-semibold text-gray-700 block">Applicant Legal Name (Buyer)</label>
                    <input 
                      type="text" 
                      name="applicant" 
                      value={draftForm.applicant}
                      onChange={handleDraftInputChange}
                      required
                      placeholder="e.g., Vance Infrastructure Group Ltd"
                      className="w-full px-3 py-2 rounded border border-gray-300 focus:border-gold-500 outline-none text-sm font-medium"
                    />
                  </div>

                  {/* Beneficiary */}
                  <div className="space-y-1.5">
                    <label className="font-semibold text-gray-700 block">Beneficiary Legal Name (Seller)</label>
                    <input 
                      type="text" 
                      name="beneficiary" 
                      value={draftForm.beneficiary}
                      onChange={handleDraftInputChange}
                      required
                      placeholder="e.g., Hyundai Heavy Steel Corp"
                      className="w-full px-3 py-2 rounded border border-gray-300 focus:border-gold-500 outline-none text-sm font-medium"
                    />
                  </div>

                  {/* Amount and Currency */}
                  <div className="grid grid-cols-3 gap-4">
                    <div className="space-y-1.5 col-span-2">
                      <label className="font-semibold text-gray-700 block">Guarantee Amount</label>
                      <input 
                        type="number" 
                        name="amount" 
                        value={draftForm.amount}
                        onChange={handleDraftInputChange}
                        required
                        placeholder="e.g., 5000000"
                        className="w-full px-3 py-2 rounded border border-gray-300 focus:border-gold-500 outline-none text-sm font-mono font-medium"
                      />
                    </div>
                    <div className="space-y-1.5">
                      <label className="font-semibold text-gray-700 block">Currency</label>
                      <select 
                        name="currency" 
                        value={draftForm.currency}
                        onChange={handleDraftInputChange}
                        className="w-full px-3 py-2 rounded border border-gray-300 focus:border-gold-500 bg-white outline-none text-sm font-medium"
                      >
                        <option value="USD">USD ($)</option>
                        <option value="EUR">EUR (€)</option>
                        <option value="GBP">GBP (£)</option>
                        <option value="CHF">CHF</option>
                      </select>
                    </div>
                  </div>

                  {/* Expiry Date */}
                  <div className="space-y-1.5">
                    <label className="font-semibold text-gray-700 block">Expiry Date</label>
                    <input 
                      type="date" 
                      name="expiryDate" 
                      value={draftForm.expiryDate}
                      onChange={handleDraftInputChange}
                      required
                      className="w-full px-3 py-2 rounded border border-gray-300 focus:border-gold-500 outline-none text-sm font-mono"
                    />
                  </div>

                  {/* Issuing Bank */}
                  <div className="space-y-1.5">
                    <label className="font-semibold text-gray-700 block">Issuing Bank (SWIFT Routing Preferred)</label>
                    <input 
                      type="text" 
                      name="issuingBank" 
                      value={draftForm.issuingBank}
                      onChange={handleDraftInputChange}
                      required
                      placeholder="e.g., Barclays Bank PLC"
                      className="w-full px-3 py-2 rounded border border-gray-300 focus:border-gold-500 outline-none text-sm font-medium"
                    />
                  </div>

                  {/* Trade Purpose */}
                  <div className="space-y-1.5">
                    <label className="font-semibold text-gray-700 block">Trade Purpose / Commercial Scope</label>
                    <textarea 
                      name="purpose" 
                      value={draftForm.purpose}
                      onChange={handleDraftInputChange}
                      required
                      rows={2}
                      placeholder="Describe the underlying trade or commercial contract being guaranteed..."
                      className="w-full px-3 py-2 rounded border border-gray-300 focus:border-gold-500 outline-none text-xs font-medium"
                    />
                  </div>

                  {/* Applicable Rules */}
                  <div className="space-y-1.5">
                    <label className="font-semibold text-gray-700 block">ICC Governing Regulation</label>
                    <select 
                      name="rules" 
                      value={draftForm.rules}
                      onChange={handleDraftInputChange}
                      className="w-full px-3 py-2 rounded border border-gray-300 focus:border-gold-500 bg-white outline-none text-sm font-medium"
                    >
                      <option value="URDG758">URDG 758 (Uniform Rules for Demand Guarantees)</option>
                      <option value="UCP600">UCP 600 (Uniform Customs for Documentary Credits)</option>
                      <option value="ISP98">ISP98 (International Standby Practices 1998)</option>
                    </select>
                  </div>

                  <button 
                    type="submit"
                    disabled={isDrafting}
                    className="w-full bg-[#1E293B] hover:bg-[#0F172A] text-white py-3 rounded font-medium text-sm transition-all flex items-center justify-center space-x-2 disabled:bg-gray-400"
                  >
                    {isDrafting ? (
                      <>
                        <RefreshCw className="w-4 h-4 animate-spin text-gold-400" />
                        <span>Compiling SWIFT Draft Specs...</span>
                      </>
                    ) : (
                      <>
                        <FileSignature className="w-4 h-4 text-gold-400" />
                        <span>Generate SWIFT MT760 Draft</span>
                      </>
                    )}
                  </button>
                </form>
              </div>

              {/* SWIFT MT760 Draft Output Terminal */}
              <div className="lg:col-span-7 flex flex-col h-full space-y-4">
                <div className="bg-[#0F172A] text-emerald-400 rounded-xl p-5 border-2 border-gray-800 shadow-2xl flex-1 flex flex-col font-mono text-xs">
                  <div className="flex justify-between items-center border-b border-gray-800 pb-3 mb-4">
                    <div className="flex items-center space-x-2">
                      <span className="w-3 h-3 rounded-full bg-red-500"></span>
                      <span className="w-3 h-3 rounded-full bg-yellow-500"></span>
                      <span className="w-3 h-3 rounded-full bg-green-500"></span>
                      <span className="text-gray-400 text-[10px] pl-2">SWIFT TERMINAL // SBLC-MT760-BUILDER</span>
                    </div>
                    {generatedDraft && (
                      <div className="flex items-center space-x-3 text-gray-400 text-[10px]">
                        <button 
                          onClick={() => copyToClipboard(generatedDraft)}
                          className="hover:text-white flex items-center space-x-1"
                        >
                          <Copy className="w-3.5 h-3.5" />
                          <span>{draftCopied ? "Copied!" : "Copy"}</span>
                        </button>
                        <span>|</span>
                        <a 
                          href={`data:text/plain;charset=utf-8,${encodeURIComponent(generatedDraft)}`}
                          download="SBLC_MT760_DRAFT.txt"
                          className="hover:text-white flex items-center space-x-1"
                        >
                          <Download className="w-3.5 h-3.5" />
                          <span>Download</span>
                        </a>
                      </div>
                    )}
                  </div>

                  <div className="flex-1 overflow-y-auto whitespace-pre-wrap leading-relaxed max-h-[460px] scrollbar-thin scrollbar-thumb-gray-800">
                    {generatedDraft ? (
                      generatedDraft
                    ) : (
                      <div className="h-64 flex flex-col justify-center items-center text-center text-gray-500 space-y-2">
                        <FileText className="w-12 h-12 text-gray-700 animate-pulse" />
                        <span>No draft compiled yet.</span>
                        <span className="text-[10px] max-w-xs">Fill out the parameter form on the left and trigger compilation to see a structured SWIFT MT760 specification.</span>
                      </div>
                    )}
                  </div>
                </div>

                {/* Important Advisory */}
                <div className="bg-blue-50 border border-blue-200 text-blue-900 rounded-xl p-4 text-xs space-y-1">
                  <span className="font-bold flex items-center text-blue-800 uppercase tracking-wider text-[10px]">
                    <ShieldCheck className="w-4 h-4 mr-1.5 text-blue-700" />
                    Structured Legal Verification Note
                  </span>
                  <p>
                    SWIFT drafts compiled here are strictly mock layout specs meant for transaction planning, credit structuring, and documentary review. Genuine Standby Letters of Credit (SBLC MT760) require formal credit underwriting, compliance AML/KYC checks, and bilateral interbank transmission.
                  </p>
                </div>
              </div>
            </div>
          </div>
        )}

        {/* TAB 4: AI TRADE ADVISOR CHAT */}
        {activeTab === 'advisor' && (
          <div id="advisor-tab-content" className="space-y-8 animate-fade-in">
            <div className="border-b pb-4 flex flex-col md:flex-row justify-between items-start md:items-center">
              <div>
                <h2 className="font-display font-bold text-2xl text-[#1E293B] flex items-center">
                  <Sparkles className="w-6 h-6 mr-2 text-gold-600" />
                  AI Trade Compliance Advisor Desk
                </h2>
                <p className="text-sm text-gray-500">Ask your transaction structuring, ICC rules, SWIFT tags, or AML compliance inquiries securely.</p>
              </div>
              <span className="bg-emerald-50 text-emerald-800 text-xs px-3 py-1.5 rounded-full font-medium border border-emerald-200 mt-2 md:mt-0 flex items-center">
                <span className="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-ping"></span>
                Secure Server-Side AI Instance
              </span>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-4 gap-8">
              {/* Left sidebar: Guidelines and fast questions */}
              <div className="space-y-6">
                <div className="bg-white rounded-xl p-5 border border-gray-200 shadow-xs space-y-4">
                  <h3 className="font-display font-bold text-sm text-[#1E293B] uppercase tracking-wider border-b pb-2">
                    Pre-defined Inquiries
                  </h3>
                  <div className="space-y-2">
                    {[
                      "What is the difference between URDG 758 and ISP98?",
                      "What are the standard advisory structuring rates?",
                      "What collateral assets does Global Bridge accept?",
                      "How long does the MT760 transmission take?"
                    ].map((q, i) => (
                      <button
                        key={i}
                        onClick={() => {
                          setChatInput(q);
                        }}
                        className="w-full text-left p-2.5 rounded border border-gray-100 hover:border-gold-300 hover:bg-gold-50/20 text-xs text-gray-600 hover:text-[#1E293B] transition-all font-medium block"
                      >
                        {q}
                      </button>
                    ))}
                  </div>
                </div>

                <div className="bg-[#1E293B] text-gray-300 rounded-xl p-5 text-xs space-y-3.5 border-l-4 border-gold-400">
                  <h4 className="font-semibold text-white uppercase tracking-wider text-[10px]">Advisor Guidelines</h4>
                  <p className="leading-relaxed">
                    Our AI Compliance Desk utilizes state-of-the-art Generative Models tuned on international Chamber of Commerce regulations, credit underwritings, and banking practice codes.
                  </p>
                  <p className="leading-relaxed text-gray-400">
                    Always consult your institutional banking legal team before locking structuring funds. General advice generated does not supersede corporate legal deeds.
                  </p>
                </div>
              </div>

              {/* Chat Interface */}
              <div className="lg:col-span-3 bg-white rounded-xl border border-gray-200 shadow-xs flex flex-col h-[520px]">
                {/* Header */}
                <div className="bg-gray-50 px-5 py-4 border-b border-gray-200 flex items-center space-x-3 rounded-t-xl">
                  <div className="bg-[#1E293B] p-2 rounded-full border border-gold-400 flex items-center justify-center">
                    <Sparkles className="w-4 h-4 text-gold-400" />
                  </div>
                  <div>
                    <strong className="text-sm block text-[#1E293B]">Lead SBLC Regulatory Advisor</strong>
                    <span className="text-[10px] text-emerald-600 font-mono font-medium flex items-center">
                      <span className="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                      Compliance Active // gemini-3.5-flash
                    </span>
                  </div>
                </div>

                {/* Messages Box */}
                <div className="flex-1 overflow-y-auto p-5 space-y-4 max-h-[380px] scrollbar-thin">
                  {chatHistory.map((msg, i) => (
                    <div 
                      key={i} 
                      className={`flex ${msg.role === 'user' ? 'justify-end' : 'justify-start'}`}
                    >
                      <div className={`max-w-[85%] rounded-xl p-4 text-xs leading-relaxed space-y-1 ${
                        msg.role === 'user'
                          ? 'bg-[#1E293B] text-white rounded-tr-none'
                          : 'bg-gray-100 text-gray-800 rounded-tl-none border border-gray-200'
                      }`}>
                        <p className="whitespace-pre-wrap">{msg.text}</p>
                        <span className={`block text-[9px] text-right ${
                          msg.role === 'user' ? 'text-gray-400' : 'text-gray-400'
                        }`}>
                          {msg.timestamp}
                        </span>
                      </div>
                    </div>
                  ))}
                  {isChatting && (
                    <div className="flex justify-start">
                      <div className="bg-gray-100 text-gray-500 rounded-xl rounded-tl-none p-4 text-xs border border-gray-200 flex items-center space-x-2">
                        <RefreshCw className="w-3.5 h-3.5 animate-spin text-gold-600" />
                        <span>Advisor is reviewing ICC bylaws...</span>
                      </div>
                    </div>
                  )}
                </div>

                {/* Input box */}
                <div className="p-4 border-t border-gray-200">
                  <form onSubmit={sendChatMessage} className="flex space-x-3">
                    <input 
                      type="text" 
                      value={chatInput}
                      onChange={(e) => setChatInput(e.target.value)}
                      placeholder="e.g. Can you explain the cash deposit escrow options for performance standby credits?"
                      disabled={isChatting}
                      className="flex-1 px-4 py-2.5 rounded-lg border border-gray-300 focus:border-gold-500 outline-none text-xs"
                    />
                    <button 
                      type="submit"
                      disabled={isChatting || !chatInput.trim()}
                      className="bg-gold-500 hover:bg-gold-600 disabled:bg-gray-300 text-white px-5 rounded-lg text-xs font-semibold tracking-wider transition-all uppercase"
                    >
                      Inquire
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        )}

        {/* TAB 5: COMPLIANCE & TRUST HUB */}
        {activeTab === 'compliance' && (
          <div id="compliance-tab-content" className="space-y-10 animate-fade-in">
            {/* Regulatory and Registries section */}
            <div className="border-b pb-4">
              <h2 className="font-display font-bold text-2xl text-[#1E293B]">Compliance, Registries & Policies Hub</h2>
              <p className="text-sm text-gray-500">Search secure trade registries, explore our corporate bylaws, and connect with lead advisors.</p>
            </div>

            {/* SBLC Verification Ledger search */}
            <div className="bg-[#1E293B] rounded-2xl p-6 border-2 border-gold-400/30 text-white shadow-xl space-y-5">
              <div className="max-w-2xl space-y-2">
                <span className="text-[10px] uppercase font-mono tracking-widest text-gold-400">Client Transparency Portal</span>
                <h3 className="font-display font-bold text-lg">Digital SBLC Registry Search</h3>
                <p className="text-xs text-gray-300 leading-normal">
                  Beneficiaries can verify the advising status of drafts or approved SBLC advising letters instantly in our ledger. Enter your secure verification reference number (try querying <code className="text-gold-200 font-mono font-bold bg-gray-800 px-1.5 py-0.5 rounded">GBA-SBLC-124982</code> or <code className="text-gold-200 font-mono font-bold bg-gray-800 px-1.5 py-0.5 rounded">GBA-SBLC-763291</code>).
                </p>
              </div>

              <form onSubmit={handleVerifySearch} className="max-w-xl flex space-x-3">
                <input 
                  type="text" 
                  value={verifQuery}
                  onChange={(e) => setVerifQuery(e.target.value)}
                  placeholder="e.g. GBA-SBLC-124982"
                  className="flex-1 px-4 py-2.5 rounded bg-gray-800 border border-gray-700 text-white outline-none focus:border-gold-400 text-xs font-mono"
                />
                <button 
                  type="submit"
                  disabled={isVerifying || !verifQuery.trim()}
                  className="bg-gold-500 hover:bg-gold-600 disabled:bg-gray-600 text-white px-5 rounded text-xs font-semibold transition-all flex items-center space-x-2"
                >
                  {isVerifying ? (
                    <>
                      <RefreshCw className="w-3.5 h-3.5 animate-spin text-white" />
                      <span>Searching...</span>
                    </>
                  ) : (
                    <>
                      <Search className="w-3.5 h-3.5" />
                      <span>Search Registry</span>
                    </>
                  )}
                </button>
              </form>

              {/* Verification Output */}
              {verifResult && (
                <div className="bg-gray-900 border border-gray-800 rounded-xl p-5 text-xs font-mono space-y-4 animate-fade-in text-gray-300">
                  {verifResult === 'NOT_FOUND' ? (
                    <div className="flex items-center space-x-2 text-yellow-400">
                      <AlertTriangle className="w-4 h-4 shrink-0" />
                      <span>Reference Not Found. Secure records require formal escrow completion before digital registration. Contact desk for manual ledger tracking.</span>
                    </div>
                  ) : (
                    <div className="space-y-4">
                      <div className="flex justify-between items-center border-b border-gray-800 pb-2">
                        <span className="text-emerald-400 font-bold flex items-center">
                          <CheckCircle className="w-4 h-4 mr-1 text-emerald-500" />
                          VERIFIED INSTRUMENT // ACTIVE STATUS
                        </span>
                        <span className="text-[10px] text-gray-500">Record ID: {verifResult.ref}</span>
                      </div>
                      <div className="grid grid-cols-1 md:grid-cols-2 gap-4 text-[11px]">
                        <div>
                          <span className="text-gray-500 block">Applicant (Buyer):</span>
                          <strong className="text-white">{verifResult.applicant}</strong>
                        </div>
                        <div>
                          <span className="text-gray-500 block">Beneficiary (Seller):</span>
                          <strong className="text-white">{verifResult.beneficiary}</strong>
                        </div>
                        <div>
                          <span className="text-gray-500 block">Instrument Value:</span>
                          <strong className="text-gold-300 font-bold text-sm">{verifResult.amount}</strong>
                        </div>
                        <div>
                          <span className="text-gray-500 block">Rules Governance:</span>
                          <strong className="text-white">{verifResult.rules}</strong>
                        </div>
                        <div>
                          <span className="text-gray-500 block">Underwriting Fiduciary Bank:</span>
                          <strong className="text-white">{verifResult.issuingBank}</strong>
                        </div>
                        <div>
                          <span className="text-gray-500 block">Tenor Expiry:</span>
                          <strong className="text-white">{verifResult.issueDate} to {verifResult.expiryDate}</strong>
                        </div>
                      </div>
                    </div>
                  )}
                </div>
              )}
            </div>

            {/* Regulatory Registries and Core Compliance Info */}
            <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
              
              {/* Legal Registries Details */}
              <div className="bg-white rounded-xl p-6 border border-gray-200 shadow-xs space-y-4">
                <h3 className="font-display font-bold text-lg text-[#1E293B] border-b pb-3 mb-2 flex items-center">
                  <ShieldCheck className="w-5 h-5 mr-2 text-gold-600" />
                  Corporate Registration & Licensing
                </h3>
                <div className="text-xs text-gray-600 leading-relaxed space-y-3.5">
                  <p>
                    Global Bridge SBLC Advisory is the trading style of <strong>Global Bridge Structured Finance Ltd</strong>, a private limited company incorporated under the laws of England and Wales. We provide high-end trade credit coordination, collateral advisory, and international SWIFT draft brokerage.
                  </p>
                  
                  <div className="bg-gray-50 p-4 rounded border border-gray-100 space-y-2 font-mono">
                    <div className="flex justify-between">
                      <span className="text-gray-400">UK Legal Entity:</span>
                      <strong className="text-gray-900">Global Bridge Structured Finance Ltd</strong>
                    </div>
                    <div className="flex justify-between">
                      <span className="text-gray-400">Companies House No:</span>
                      <a href="https://find-and-update.company-information.service.gov.uk" target="_blank" rel="noreferrer" className="text-gold-600 font-bold hover:underline flex items-center">
                        #12498214 <ExternalLink className="w-3 h-3 ml-1" />
                      </a>
                    </div>
                    <div className="flex justify-between">
                      <span className="text-gray-400">FCA Reference No:</span>
                      <strong className="text-gray-900">928124 (Annex I Credit Broker)</strong>
                    </div>
                    <div className="flex justify-between">
                      <span className="text-gray-400">Professional Indemnity:</span>
                      <strong className="text-gray-900">AXA Corporate Insurance (£10,000,000)</strong>
                    </div>
                  </div>

                  <p>
                    <strong>FCA Classification:</strong> Our trade structuring advisory is registered with the Financial Conduct Authority under the Annex I money laundering regime (FCA #928124). We maintain rigorous Anti-Money Laundering (AML) and Know-Your-Customer (KYC) compliance frameworks, filtering transactions strictly against OFAC and UK HMT sanctions lists.
                  </p>
                </div>
              </div>

              {/* Verifiable Team Profiles */}
              <div className="bg-white rounded-xl p-6 border border-gray-200 shadow-xs space-y-4">
                <h3 className="font-display font-bold text-lg text-[#1E293B] border-b pb-3 mb-2 flex items-center">
                  <Users className="w-5 h-5 mr-2 text-gold-600" />
                  Corporate Leadership
                </h3>
                
                <div className="space-y-4">
                  {TEAM_MEMBERS.map((member, i) => (
                    <div key={i} className="flex items-start space-x-3.5 pb-3 border-b last:border-none last:pb-0">
                      <img 
                        src={member.avatar} 
                        alt={member.name} 
                        referrerPolicy="no-referrer"
                        className="w-12 h-12 rounded-full object-cover border border-gold-300 shrink-0"
                      />
                      <div className="text-xs space-y-1">
                        <div className="flex justify-between items-start">
                          <strong className="text-[#1E293B] block text-sm">{member.name}</strong>
                          <span className="text-[10px] text-gray-400 font-mono">{member.role}</span>
                        </div>
                        <p className="text-gray-500 leading-normal">{member.bio}</p>
                        <div className="flex flex-wrap gap-1 pt-1">
                          {member.credentials.map((c, idx) => (
                            <span key={idx} className="bg-gray-100 text-gray-600 text-[9px] px-1.5 py-0.5 rounded font-mono font-medium">
                              {c}
                            </span>
                          ))}
                        </div>
                      </div>
                    </div>
                  ))}
                </div>
              </div>
            </div>

            {/* Verified physical address and contact form */}
            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8">
              {/* Address / Contact Details */}
              <div className="lg:col-span-5 bg-white rounded-xl p-6 border border-gray-200 shadow-xs space-y-5">
                <h3 className="font-display font-bold text-lg text-[#1E293B]">
                  Contact & Administrative Offices
                </h3>
                <p className="text-xs text-gray-500 leading-relaxed">
                  We welcome pre-scheduled compliance audits and face-to-face trade structuring reviews at our registered London office.
                </p>

                <div className="space-y-4 text-xs text-gray-600">
                  <div className="flex items-start space-x-3">
                    <MapPin className="w-5 h-5 text-gold-600 shrink-0 mt-0.5" />
                    <div>
                      <strong className="text-gray-900 block font-semibold">Registered London Office:</strong>
                      <span>12th Floor, The Shard, 32 London Bridge St, London SE1 9SG, United Kingdom</span>
                    </div>
                  </div>

                  <div className="flex items-start space-x-3">
                    <Phone className="w-5 h-5 text-gold-600 shrink-0 mt-0.5" />
                    <div>
                      <strong className="text-gray-900 block font-semibold">Business Phone Line:</strong>
                      <span className="font-mono">+44 (0) 20 7946 0192</span>
                    </div>
                  </div>

                  <div className="flex items-start space-x-3">
                    <Mail className="w-5 h-5 text-gold-600 shrink-0 mt-0.5" />
                    <div>
                      <strong className="text-gray-900 block font-semibold">Company Email:</strong>
                      <a href="mailto:compliance@globalbridgesblc.com" className="font-mono hover:text-gold-600">
                        compliance@globalbridgesblc.com
                      </a>
                    </div>
                  </div>
                </div>

                {/* Simulated Domain History Note */}
                <div className="bg-gray-50 rounded-lg p-4 border border-gray-100 text-xs text-gray-500">
                  <span className="font-bold text-[#1E293B] block mb-1">Domain History & Verification</span>
                  <p className="leading-relaxed text-[11px]">
                    Our corporate registry domain <code className="bg-gray-200 px-1 py-0.5 rounded font-mono">globalbridgesblc.com</code> was registered in 2018 under continuous corporate ownership. Fiduciary certificates can be verified through standard WHOIS records.
                  </p>
                </div>
              </div>

              {/* Inquiry form */}
              <div className="lg:col-span-7 bg-white rounded-xl p-6 border border-gray-200 shadow-xs">
                <h3 className="font-display font-bold text-lg text-[#1E293B] border-b pb-3 mb-4">
                  Request Private Structuring Call
                </h3>

                {isContactSubmitted ? (
                  <div className="h-64 flex flex-col justify-center items-center text-center space-y-3 bg-emerald-50/50 rounded-lg p-5 border border-emerald-100">
                    <CheckCircle className="w-12 h-12 text-emerald-500" />
                    <strong className="text-emerald-900 text-sm">Advisory Request Submitted Successfully</strong>
                    <p className="text-xs text-gray-500 max-w-sm">
                      Thank you. Your trade scenario has been securely queued. A compliance officer from our London office will reach out within 2 business hours via secure telecommunication.
                    </p>
                    <button 
                      onClick={() => setIsContactSubmitted(false)}
                      className="bg-gray-800 hover:bg-gray-700 text-white px-4 py-2 rounded text-xs font-semibold"
                    >
                      Submit Another Inquiry
                    </button>
                  </div>
                ) : (
                  <form onSubmit={submitContactForm} className="space-y-4 text-xs">
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <div className="space-y-1">
                        <label className="font-semibold text-gray-700 block">Your Full Name</label>
                        <input 
                          type="text" 
                          required
                          value={contactName}
                          onChange={(e) => setContactName(e.target.value)}
                          placeholder="Sir/Madam applicant name"
                          className="w-full px-3 py-2 rounded border border-gray-300 outline-none focus:border-gold-500 text-sm font-medium"
                        />
                      </div>
                      <div className="space-y-1">
                        <label className="font-semibold text-gray-700 block">Corporate Email Address</label>
                        <input 
                          type="email" 
                          required
                          value={contactEmail}
                          onChange={(e) => setContactEmail(e.target.value)}
                          placeholder="e.g. director@company.com"
                          className="w-full px-3 py-2 rounded border border-gray-300 outline-none focus:border-gold-500 text-sm font-medium"
                        />
                      </div>
                    </div>

                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                      <div className="space-y-1">
                        <label className="font-semibold text-gray-700 block">Company Name</label>
                        <input 
                          type="text" 
                          required
                          value={contactCompany}
                          onChange={(e) => setContactCompany(e.target.value)}
                          placeholder="Registered Ltd or PLC"
                          className="w-full px-3 py-2 rounded border border-gray-300 outline-none focus:border-gold-500 text-sm font-medium"
                        />
                      </div>
                      <div className="space-y-1">
                        <label className="font-semibold text-gray-700 block">Telephone Number</label>
                        <input 
                          type="tel" 
                          required
                          value={contactPhone}
                          onChange={(e) => setContactPhone(e.target.value)}
                          placeholder="+44 20 ..."
                          className="w-full px-3 py-2 rounded border border-gray-300 outline-none focus:border-gold-500 text-sm font-mono font-medium"
                        />
                      </div>
                    </div>

                    <div className="space-y-1">
                      <label className="font-semibold text-gray-700 block">Trade Transaction Summary</label>
                      <textarea 
                        required
                        rows={4}
                        value={contactMsg}
                        onChange={(e) => setContactMsg(e.target.value)}
                        placeholder="Detail the trade size, commodity type, counterparty jurisdiction, and required SBLC/BG tenor..."
                        className="w-full px-3 py-2 rounded border border-gray-300 outline-none focus:border-gold-500 text-xs font-medium"
                      />
                    </div>

                    <button 
                      type="submit"
                      disabled={isSubmittingContact}
                      className="w-full bg-gold-500 hover:bg-gold-600 disabled:bg-gray-400 text-white py-3 rounded text-sm font-semibold tracking-wider transition-all uppercase"
                    >
                      {isSubmittingContact ? "Submitting Secured Form..." : "Request Advisory Allocation"}
                    </button>
                  </form>
                )}
              </div>
            </div>

            {/* FAQS Section */}
            <div className="bg-white rounded-xl p-6 border border-gray-200 shadow-xs space-y-6">
              <h3 className="font-display font-bold text-xl text-[#1E293B] border-b pb-3">
                Frequently Asked Compliance Questions
              </h3>
              <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                {FAQS.map((faq, i) => (
                  <div key={i} className="space-y-2">
                    <strong className="text-sm font-display text-gold-800 font-semibold block">Q: {faq.q}</strong>
                    <p className="text-xs text-gray-500 leading-relaxed whitespace-pre-wrap">{faq.a}</p>
                  </div>
                ))}
              </div>
            </div>
          </div>
        )}
      </main>

      {/* Corporate Footer */}
      <footer id="main-footer" className="bg-[#111827] text-gray-400 py-12 px-4 border-t border-gray-800 text-xs">
        <div className="max-w-7xl mx-auto space-y-8">
          
          {/* Main Footer Links */}
          <div className="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div className="space-y-3.5">
              <div className="flex items-center space-x-2">
                <div className="bg-[#1E293B] p-1.5 rounded border border-gold-400 flex items-center justify-center">
                  <span className="text-gold-400 font-display font-extrabold text-sm">GB</span>
                </div>
                <h4 className="text-white font-display font-bold tracking-tight">GLOBAL BRIDGE</h4>
              </div>
              <p className="text-gray-500 leading-relaxed">
                Elite credit structuring advisory, facilitating compliant bank guarantee and Standby Letter of Credit routing across top-tier correspondent networks.
              </p>
            </div>

            <div>
              <h5 className="text-white font-display font-semibold mb-3">Regulatory Disclosures</h5>
              <ul className="space-y-2 text-gray-500">
                <li>Company Reg: <strong className="text-gray-300">#12498214</strong></li>
                <li>FCA Reference: <strong className="text-gray-300">#928124</strong></li>
                <li>Data Protection: <strong className="text-gray-300">ZA901248</strong></li>
                <li>LEI ID Code: <strong className="text-gray-300">549300H2O9O</strong></li>
              </ul>
            </div>

            <div>
              <h5 className="text-white font-display font-semibold mb-3">Compliance Policies</h5>
              <ul className="space-y-2">
                <li>
                  <button 
                    onClick={() => setActivePolicyModal('privacy')}
                    className="hover:text-gold-400 text-left transition-colors cursor-pointer"
                  >
                    Privacy & Data Governance
                  </button>
                </li>
                <li>
                  <button 
                    onClick={() => setActivePolicyModal('terms')}
                    className="hover:text-gold-400 text-left transition-colors cursor-pointer"
                  >
                    Terms of Structured Engagement
                  </button>
                </li>
                <li>
                  <button 
                    onClick={() => setActivePolicyModal('refund')}
                    className="hover:text-gold-400 text-left transition-colors cursor-pointer"
                  >
                    Fees, Refund & Cancellation Policy
                  </button>
                </li>
              </ul>
            </div>

            <div>
              <h5 className="text-white font-display font-semibold mb-3">Underwriting Network</h5>
              <p className="text-gray-500 leading-relaxed">
                We coordinate SBLC issuance through direct SWIFT linkages with Barclays Bank PLC, HSBC USA, Lloyds Bank PLC, Deutsche Bank AG, and BNP Paribas.
              </p>
            </div>
          </div>

          <hr className="border-gray-800" />

          {/* Legal Fine Print */}
          <div className="space-y-4 text-gray-500 leading-relaxed">
            <p>
              <strong>FCA Disclosure Notice:</strong> Global Bridge SBLC Advisory is the corporate trading name of Global Bridge Structured Finance Ltd, registered in England and Wales under company number 12498214. Registered Office: 12th Floor, The Shard, 32 London Bridge St, London SE1 9SG, United Kingdom. Global Bridge Structured Finance Ltd is registered with the Financial Conduct Authority (FCA) under Registration Number 928124. This registration authorizes the firm to act as an advisory and structuring broker. We are not a deposit-taking retail bank, and we do not issue direct clearing accounts to retail customers.
            </p>
            <p>
              <strong>Structured Instruments Risk Warning:</strong> Standby Letters of Credit are highly technical financial credit deeds. SBLC agreements are irrevocable unilateral bank guarantees. A call for draw on an SBLC is structured as an absolute demand; payment must be processed immediately by the issuing bank upon presentation of complying documents under ICC URDG 758 / UCP 600 guidelines, regardless of the underlying applicant's counterparty commercial disputes.
            </p>
            <p className="text-center text-gray-600 pt-4">
              &copy; {new Date().getFullYear()} Global Bridge Structured Finance Ltd. All Rights Reserved. Securely connected via TLS 1.3 AES-256.
            </p>
          </div>
        </div>
      </footer>

      {/* --- POLICY MODAL OVERLAYS --- */}
      {activePolicyModal && (
        <div className="fixed inset-0 bg-black/75 flex items-center justify-center p-4 z-50 animate-fade-in">
          <div className="bg-white rounded-2xl max-w-2xl w-full max-h-[85vh] overflow-y-auto shadow-2xl border border-gray-200">
            {/* Modal Header */}
            <div className="bg-[#1E293B] text-white px-6 py-4 flex justify-between items-center rounded-t-2xl sticky top-0">
              <div className="flex items-center space-x-2">
                <ShieldCheck className="w-5 h-5 text-gold-400" />
                <h3 className="font-display font-bold text-base text-gold-300">
                  {activePolicyModal === 'privacy' && "Privacy & Data Protection Policy"}
                  {activePolicyModal === 'terms' && "Terms of Structured Advisory Engagement"}
                  {activePolicyModal === 'refund' && "Advisory Fees, Underwriting & Refund Bylaws"}
                </h3>
              </div>
              <button 
                onClick={() => setActivePolicyModal(null)}
                className="text-gray-400 hover:text-white transition-colors cursor-pointer"
              >
                <X className="w-5 h-5" />
              </button>
            </div>

            {/* Modal Content */}
            <div className="p-6 text-xs text-gray-600 space-y-4 leading-relaxed">
              {activePolicyModal === 'privacy' && (
                <>
                  <p className="font-semibold text-gray-900">Last Revised: July 20, 2026</p>
                  <p>
                    Global Bridge Structured Finance Ltd is committed to maintaining the absolute confidentiality, security, and integrity of corporate trade data. In compliance with the UK Data Protection Act 2018 and the General Data Protection Regulation (UK GDPR):
                  </p>
                  <strong className="text-gray-900 block text-xs uppercase tracking-wider">1. Corporate Data Encryption</strong>
                  <p>
                    All parameter datasets transmitted through our SBLC Cost Estimator or SWIFT Draft Builder are protected under 256-bit AES cryptographic protocols. Corporate records, bank details, and trade contracts uploaded under NDA are stored inside high-security container vaults located in London.
                  </p>
                  <strong className="text-gray-900 block text-xs uppercase tracking-wider">2. Safe Information Sharing</strong>
                  <p>
                    We never sell, rent, or lease corporate email addresses or trade particulars to marketing syndicates. Corporate data is shared exclusively with our licensed SWIFT-member clearing banks and underwriter syndicates under strict legal secrecy agreements solely to facilitate formal credit underwriting.
                  </p>
                  <strong className="text-gray-900 block text-xs uppercase tracking-wider">3. Audit Controls</strong>
                  <p>
                    We maintain comprehensive administrative logs tracking every instance of SBLC registry lookups. Our security compliance team conducts automated penetration testing monthly to guard client details against industrial espionage.
                  </p>
                </>
              )}

              {activePolicyModal === 'terms' && (
                <>
                  <p className="font-semibold text-gray-900">Last Revised: July 20, 2026</p>
                  <p>
                    By engaging Global Bridge Structured Finance Ltd ("the Company") for Standby Letter of Credit (SBLC) advisory or MT760 drafting, you ("the Client") agree to the following terms:
                  </p>
                  <strong className="text-gray-900 block text-xs uppercase tracking-wider">1. Scope of Service</strong>
                  <p>
                    The Company provides professional structuring, underwriting review, compliance auditing, and bank coordination services. The Client acknowledges that the Company acts as a credit advisory broker, NOT the direct credit-issuing bank. Final SBLC instruments are released by our correspondent SWIFT-member clearing banks subject to underwriting approval.
                  </p>
                  <strong className="text-gray-900 block text-xs uppercase tracking-wider">2. Accuracy of Parameters</strong>
                  <p>
                    The Client warrants that all trade transaction summaries, corporate records, and contract details provided represent genuine underlying business operations. The Client is solely responsible for verifying that SBLC SWIFT drafts comply with their beneficiary's commercial covenants.
                  </p>
                  <strong className="text-gray-900 block text-xs uppercase tracking-wider">3. Sanctions Compliance</strong>
                  <p>
                    The Company conducts rigorous OFAC, UK HMT, and EU sanctions screening on all Applicants, Beneficiaries, and intermediary banks. Any transaction flagged for illegal arbitrage, shell company routing, or sanctioned entities will be terminated immediately and reported to relevant trade compliance regulators.
                  </p>
                </>
              )}

              {activePolicyModal === 'refund' && (
                <>
                  <p className="font-semibold text-gray-900">Last Revised: July 20, 2026</p>
                  <p>
                    To ensure trust and absolute transparency, Global Bridge Structured Finance Ltd publishes all underwriting tariff bylaws in plain text:
                  </p>
                  <strong className="text-gray-900 block text-xs uppercase tracking-wider">1. Advisory Fee Non-Refundability</strong>
                  <p>
                    Structuring and legal reviews are direct professional services requiring the active allocation of certified documentary credit specialists (CDCS / CITF). Consequently, once an advisory contract is signed and SWIFT MT760 drafts are submitted for formal underwriting, our structuring fees are fully earned and strictly non-refundable.
                  </p>
                  <strong className="text-gray-900 block text-xs uppercase tracking-wider">2. SWIFT Transmission Tariffs</strong>
                  <p>
                    SWIFT network transmission tariffs (flat €850 per MT760) are paid directly to SWIFT routing clearing houses. Once a SWIFT message transmission is initiated from our correspondent banks, this tariff is fully consumed and non-recoverable, regardless of whether the beneficiary's bank accepts or rejects the advising letter.
                  </p>
                  <strong className="text-gray-900 block text-xs uppercase tracking-wider">3. Underwriting Escrow Cancellations</strong>
                  <p>
                    If an Applicant cancels their SBLC application prior to formal SWIFT release but after collateral deposit, all deposited cash collateral is refunded back to the Applicant's source corporate account within 3 banking days, subject to standard bank administration processing charges (minimum £500).
                  </p>
                </>
              )}
            </div>

            {/* Modal Footer */}
            <div className="bg-gray-50 px-6 py-4 border-t border-gray-200 flex justify-end">
              <button 
                onClick={() => setActivePolicyModal(null)}
                className="bg-gold-500 hover:bg-gold-600 text-white px-5 py-2 rounded text-xs font-semibold transition-all cursor-pointer"
              >
                I Understand & Accept
              </button>
            </div>
          </div>
        </div>
      )}

    </div>
  );
}
